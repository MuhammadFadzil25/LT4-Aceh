<?php

namespace App\Http\Controllers\DewanJuri;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Score;
use App\Models\Team;
use App\Services\Perlombaan\PenilaianJuriService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class PenilaianJuriController extends Controller
{
    public function __construct(
        private readonly PenilaianJuriService $penilaianJuriService,
    ) {}

    private function activeEvent(): Event
    {
        return Event::where('is_active', true)->first() ?? Event::firstOrFail();
    }

    public function index(Request $request)
    {
        return view('juri.penilaian', $this->penilaianJuriService->buildWorkspaceData(
            Auth::user(),
            $this->activeEvent(),
            $request->query('lomba'),
            $request->query('tab')
        ));
    }

    public function statusFeed(Request $request)
    {
        $data = $this->penilaianJuriService->buildWorkspaceData(
            Auth::user(),
            $this->activeEvent(),
            $request->query('lomba'),
            $request->query('tab')
        );

        if (! $data['competition']) {
            return response()->json(['ok' => false, 'message' => 'Mata lomba tidak ditemukan.'], 404);
        }

        return response()->json([
            'ok' => true,
            'updated_at' => $data['updatedAt'],
            'window_info' => $data['windowInfo'],
            'panel_judges' => $data['panelJudges'],
            'teams_by_gender' => $data['teamsByGender'],
            'stats' => $data['stats'],
        ], 200, [
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
        ]);
    }

    public function simpanNilai(Request $request, Team $team)
    {
        $user = Auth::user();
        $event = $this->activeEvent();

        $assignment = $this->penilaianJuriService->resolveAssignment(
            $user,
            $event,
            $request->input('lomba', $request->query('lomba')),
            $request->filled('competition_id') ? (int) $request->input('competition_id') : null
        );

        if (! $assignment || ! $assignment->competition || $team->event_id !== $event->id) {
            abort(403, 'Anda tidak ditugaskan pada mata lomba ini.');
        }

        $comp = $assignment->competition;
        $criteria = $comp->rubricCriteria()->orderBy('sort_order')->get();

        $existing = Score::where('competition_id', $comp->id)
            ->where('team_id', $team->id)
            ->where('judge_assignment_id', $assignment->id)
            ->first();

        $teamDisplay = $this->penilaianJuriService->formatTeamDisplayName($team);

        if ($existing && in_array($existing->status, ['submitted', 'overridden'], true)) {
            return back()->with('error', 'Nilai '.$teamDisplay.' sudah dikunci (final) dan tidak dapat diubah lagi.');
        }

        $windowInfo = $this->penilaianJuriService->statusJendelaNilai($comp);

        if ($windowInfo['state'] === 'belum_mulai') {
            $errMsg = $windowInfo['banner_title'].'. '.$windowInfo['banner_message'];
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $errMsg], 423);
            }

            return back()->with('error', $errMsg);
        }

        if ($windowInfo['state'] === 'selesai') {
            $errMsg = 'Input nilai untuk '.$comp->code.' sudah selesai dan dikunci.';
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $errMsg], 423);
            }

            return back()->with('error', $errMsg);
        }

        if ($windowInfo['state'] === 'terkunci' || ($existing && $existing->status === 'locked_late')) {
            $this->penilaianJuriService->kunciTerlambat($assignment, $comp, $team, $event, $user);

            $errMsg = 'Jendela waktu input nilai sudah ditutup oleh server. Form terkunci & dieskalasi ke Admin IT.';
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $errMsg], 423);
            }

            return back()->with('error', $errMsg);
        }

        $mode = $request->input('mode') === 'submit' ? 'submit' : 'draft';

        $rules = [
            'scores' => ['required', 'array'],
            'penalty_points' => ['nullable', 'numeric', 'min:0', 'max:50'],
            'penalty_reason' => ['nullable', 'string', 'max:300'],
            'is_disqualified' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:400'],
            'form_photo' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:3072'],
            'signature_data' => [$mode === 'submit' ? 'required' : 'nullable', 'string'],
        ];

        foreach ($criteria as $crit) {
            $rules['scores.'.$crit->id] = ['required', 'numeric', 'min:'.$crit->min_score, 'max:'.$crit->max_score];
        }

        $validator = Validator::make($request->all(), $rules, [
            'signature_data.required' => 'Tanda tangan digital wajib diisi sebelum finalisasi nilai.',
            'scores.*.min' => 'Nilai indikator tidak boleh di bawah batas minimal standar rubrik.',
            'scores.*.max' => 'Nilai indikator tidak boleh melebihi batas maksimal standar rubrik.',
        ]);

        if ($validator->fails()) {
            $errFirst = $validator->errors()->first();

            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $errFirst], 422)
                : back()->with('error', $errFirst)->withInput();
        }

        $validated = $validator->validated();
        $isDisqualified = $request->boolean('is_disqualified');
        $penaltyPoints = (float) ($validated['penalty_points'] ?? 0);
        $penaltyReason = trim((string) ($validated['penalty_reason'] ?? ''));

        if (($penaltyPoints > 0 || $isDisqualified) && $penaltyReason === '') {
            $msgPenalty = 'Alasan penalti / diskualifikasi wajib diisi jika poin pengurangan atau DQ aktif.';

            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msgPenalty], 422)
                : back()->with('error', $msgPenalty);
        }

        $this->penilaianJuriService->simpanNilai(
            $assignment,
            $comp,
            $team,
            $event,
            $criteria,
            $existing,
            $validated,
            $mode,
            $isDisqualified,
            $request->file('form_photo'),
            $user
        );

        $successMsg = $mode === 'submit'
            ? 'Nilai '.$teamDisplay.' terkunci resmi & tercatat di audit log.'
            : 'Draft nilai '.$teamDisplay.' berhasil disimpan.';

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'team_id' => $team->id, 'message' => $successMsg]);
        }

        return redirect()
            ->route('juri.penilaian', ['tab' => $team->gender, 'lomba' => $comp->code])
            ->with('synced_team_id', $team->id)
            ->with('success', $successMsg);
    }

    public function unggahFotoLembar(Request $request, Team $team)
    {
        $user = Auth::user();
        $event = $this->activeEvent();

        $assignment = $this->penilaianJuriService->resolveAssignment(
            $user,
            $event,
            $request->input('lomba', $request->query('lomba')),
            $request->filled('competition_id') ? (int) $request->input('competition_id') : null
        );

        if (! $assignment || ! $assignment->competition || $team->event_id !== $event->id) {
            abort(403, 'Anda tidak ditugaskan pada mata lomba ini.');
        }

        $comp = $assignment->competition;
        $windowInfo = $this->penilaianJuriService->statusJendelaNilai($comp);

        if ($windowInfo['state'] === 'belum_mulai') {
            $errMsg = $windowInfo['banner_title'].'. '.$windowInfo['banner_message'];
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $errMsg], 423);
            }

            return back()->with('error', $errMsg);
        }

        $validated = $request->validate([
            'form_photo' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'form_photo.required' => 'Pilih foto atau file berkas terlebih dahulu.',
            'form_photo.mimes' => 'Format berkas harus JPG, PNG, WEBP, atau PDF.',
            'form_photo.max' => 'Ukuran berkas maksimal 5 MB.',
        ]);

        $uploaded = $this->penilaianJuriService->unggahFotoLembar(
            $assignment,
            $comp,
            $team,
            $validated['form_photo'],
            $user
        );

        $teamDisplay = $this->penilaianJuriService->formatTeamDisplayName($team);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'team_id' => $team->id,
                'photo_url' => $uploaded['photo_url'],
                'message' => 'Foto berkas '.$teamDisplay.' berhasil diunggah.',
            ]);
        }

        return back()->with('success', 'Foto berkas '.$teamDisplay.' berhasil diunggah.');
    }

    public function unggahBerkasAsli(Request $request)
    {
        $assignment = $this->penilaianJuriService->resolveAssignment(
            Auth::user(),
            $this->activeEvent(),
            $request->input('lomba', $request->query('lomba')),
            $request->filled('competition_id') ? (int) $request->input('competition_id') : null
        );

        if (! $assignment || ! $assignment->competition) {
            abort(403, 'Anda belum ditugaskan pada mata lomba aktif.');
        }

        $validated = $request->validate([
            'official_sheet' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
            'scoring_scheme' => ['nullable', Rule::in(['skema_1_langsung', 'skema_2_pasca_lomba'])],
        ], [
            'official_sheet.required' => 'Pilih file scan/foto lembar penilaian asli terlebih dahulu.',
            'official_sheet.mimes' => 'Format berkas harus PDF, JPG, PNG, atau WEBP.',
            'official_sheet.max' => 'Ukuran berkas maksimal 5 MB.',
        ]);

        $this->penilaianJuriService->unggahBerkasAsli($assignment, $validated['official_sheet'], $validated['scoring_scheme'] ?? null, Auth::user());

        return back()->with('success', 'Berkas lembar penilaian asli '.$assignment->competition->code.' berhasil diarsipkan secara aman.');
    }
}
