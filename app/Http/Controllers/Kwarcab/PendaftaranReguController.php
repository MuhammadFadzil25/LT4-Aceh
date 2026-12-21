<?php

namespace App\Http\Controllers\Kwarcab;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Team;
use App\Services\Administrasi\IdentitasKontingenService;
use App\Services\Administrasi\JadwalPendaftaranService;
use App\Services\Administrasi\PendaftaranReguService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PendaftaranReguController extends Controller
{
    public function __construct(
        private readonly IdentitasKontingenService $identitasKontingenService,
        private readonly JadwalPendaftaranService $jadwalPendaftaranService,
        private readonly PendaftaranReguService $pendaftaranReguService,
    ) {}

    private function activeEvent(): Event
    {
        return Event::where('is_active', true)->first() ?? Event::firstOrFail();
    }

    public function index(Request $request, string $gender)
    {
        $ctx = $this->pendaftaranReguService->muatKonteksKwarcab(Auth::user(), $this->activeEvent());
        $event = $ctx['event'];
        $team = $ctx['teams']->get($gender);

        if (! $team) {
            abort(404);
        }

        $teamData = $this->pendaftaranReguService->formatTeamData($team, $event, $ctx['kontingenDocs']);
        $filledSlots = $teamData['participants']->pluck('model.slot_number')->all();
        $missingSlots = collect(range(1, 8))
            ->reject(fn (int $slotNum) => in_array($slotNum, $filledSlots, true))
            ->values()
            ->all();

        return view('kwarcab.pendaftaran-regu', [
            'user' => $ctx['user'],
            'activeEvent' => $event,
            'kwarcab' => $ctx['kwarcab'],
            'cleanName' => $ctx['cleanName'],
            'kwarcabTitle' => $ctx['kwarcabTitle'],
            'window' => $ctx['window'],
            'gender' => $gender,
            'genderLabel' => $gender === 'putra' ? 'Putra' : 'Putri',
            'otherGender' => $gender === 'putra' ? 'putri' : 'putra',
            'kontingenDocs' => $ctx['kontingenDocs'],
            'teamData' => $teamData,
            'profileEditable' => $ctx['teams']->every(fn (Team $item) => $this->jadwalPendaftaranService->canKwarcabEditTeam($item, $event)),
            'stepProgress' => $teamData['step_progress'],
            'missingSlots' => $missingSlots,
            'openParticipantId' => $request->query('peserta') ? (int) $request->query('peserta') : null,
            'minAge' => $event->min_age_years ?? 11,
            'maxAge' => $event->max_age_years ?? 15,
            'cutoffDate' => ($event->age_cutoff_date ?? $event->start_date)?->format('Y-m-d') ?? '2027-04-04',
        ]);
    }

    public function simpanProfilKwarcab(Request $request, Team $team)
    {
        $event = $this->activeEvent();
        $kwarcab = $this->identitasKontingenService->resolveKwarcabForUser(Auth::user());

        if ($team->kwarcab_id !== $kwarcab->id || $team->event_id !== $event->id) {
            abort(403);
        }

        $teams = $kwarcab->teams()->where('event_id', $event->id)->get();
        if ($teams->contains(fn (Team $item) => ! $this->jadwalPendaftaranService->canKwarcabEditTeam($item, $event))) {
            return back()->with('error', 'Profil bersama tidak dapat diubah selama ada regu yang terkunci.');
        }

        $validated = $request->validate([
            'contact_person' => ['required', 'string', 'max:120'],
            'contact_phone' => ['required', 'string', 'max:30'],
        ]);

        $this->pendaftaranReguService->simpanProfilKwarcab($kwarcab, $validated, Auth::user());

        return redirect()->route('kwarcab.pendaftaran.regu', ['gender' => $team->gender])
            ->with('success', 'Kontak Kwarcab berhasil disimpan.');
    }

    public function perbaruiInfoRegu(Request $request, Team $team)
    {
        $event = $this->activeEvent();
        $kwarcab = $this->identitasKontingenService->resolveKwarcabForUser(Auth::user());

        if ($team->kwarcab_id !== $kwarcab->id) {
            abort(403);
        }

        if (! $this->jadwalPendaftaranService->canKwarcabEditTeam($team, $event)) {
            return back()->with('error', 'Data regu sudah dikunci dan tidak dapat diubah. Hubungi Panitia Kwarda jika perlu revisi.');
        }

        $validated = $request->validate([
            'school_name' => ['required', 'string', 'max:150'],
            'school_gudep_number' => ['required', 'string', 'max:60'],
            'name' => ['required', 'string', 'max:120'],
            'emergency_contact_name' => ['nullable', 'string', 'max:120'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:30'],
            'health_notes' => ['nullable', 'string', 'max:600'],
        ]);

        $this->pendaftaranReguService->perbaruiInfoRegu($team, $kwarcab, $validated, Auth::user());

        return redirect()
            ->route('kwarcab.pendaftaran.regu', ['gender' => $team->gender])
            ->with('success', 'Asal sekolah dan nama regu berhasil disimpan.');
    }

    public function simpanBindamping(Request $request, Team $team)
    {
        $event = $this->activeEvent();
        $kwarcab = $this->identitasKontingenService->resolveKwarcabForUser(Auth::user());

        if ($team->kwarcab_id !== $kwarcab->id) {
            abort(403);
        }

        if (! $this->jadwalPendaftaranService->canKwarcabEditTeam($team, $event)) {
            return back()->with('error', 'Data regu sudah dikunci. Data Pembina Pendamping tidak dapat diubah kecuali izin revisi dibuka Kwarda.');
        }

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'nta_number' => ['required', 'string', 'max:40'],
            'phone' => ['required', 'string', 'max:30'],
            'qualification' => ['required', Rule::in(['KMD', 'KML', 'KPD', 'KPL'])],
            'bpjs_number' => ['required', 'digits:13'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $this->pendaftaranReguService->simpanBindamping($team, $kwarcab, $validated, $request->file('photo'), Auth::user());

        return redirect()
            ->route('kwarcab.pendaftaran.regu', ['gender' => $team->gender])
            ->with('success', 'Data Pembina Pendamping berhasil disimpan.');
    }

    public function kirimRegu(Team $team)
    {
        $event = $this->activeEvent();
        $kwarcab = $this->identitasKontingenService->resolveKwarcabForUser(Auth::user());

        if ($team->kwarcab_id !== $kwarcab->id) {
            abort(403);
        }

        if ($team->event_id !== $event->id || ! $this->jadwalPendaftaranService->canKwarcabEditTeam($team, $event)) {
            return back()->with('error', 'Pendaftaran regu tidak dapat dikirim pada status atau jadwal ini.');
        }

        $readiness = $this->pendaftaranReguService->evaluateTeamReadiness($team, $event);
        if (! $readiness['ready']) {
            return redirect()->route('kwarcab.pendaftaran.regu', ['gender' => $team->gender])
                ->with('registration_missing', true)
                ->with('error', 'Lengkapi seluruh tahapan sebelum mengirim pendaftaran.');
        }

        $this->pendaftaranReguService->kirimRegu($team, $kwarcab, Auth::user());

        return redirect()
            ->route('kwarcab.pendaftaran.regu', ['gender' => $team->gender])
            ->with('success', 'Pendaftaran Regu '.($team->gender === 'putra' ? 'Putra' : 'Putri').' resmi dikirim ke Kwarda.');
    }

    public function promosiCadangan(Request $request, Team $team)
    {
        $event = $this->activeEvent();
        $kwarcab = $this->identitasKontingenService->resolveKwarcabForUser(Auth::user());

        if ($team->kwarcab_id !== $kwarcab->id) {
            abort(403);
        }

        $validated = $request->validate([
            'target_participant_id' => ['required', 'integer'],
            'reserve_participant_id' => ['required', 'integer'],
        ]);

        $result = $this->pendaftaranReguService->promosiCadangan(
            $team,
            $kwarcab,
            $event,
            (int) $validated['target_participant_id'],
            (int) $validated['reserve_participant_id'],
            Auth::user()
        );

        if (! $result['ok']) {
            return back()->with('error', $result['error']);
        }

        return redirect()
            ->route('kwarcab.pendaftaran.regu', ['gender' => $team->gender, 'peserta' => $result['reserve']->id])
            ->with('success', $result['reserve']->full_name.' berhasil naik ke tim inti ('.$result['target_label'].').');
    }
}
