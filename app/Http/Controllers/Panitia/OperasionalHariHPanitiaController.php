<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\CompetitionCheckin;
use App\Models\Event;
use App\Models\Participant;
use App\Models\ScoreProtest;
use App\Models\ScoreRevision;
use App\Models\Team;
use App\Models\User;
use App\Services\Administrasi\IdentitasKontingenService;
use App\Services\Notifikasi\LogAktivitasService;
use App\Services\Perlombaan\PapanSkorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class OperasionalHariHPanitiaController extends Controller
{
    public function __construct(
        private readonly IdentitasKontingenService $statusPendaftaranService,
        private readonly PapanSkorService $papanSkorService,
        private readonly LogAktivitasService $notifikasiService,
    ) {}

    private function activeEvent(): Event
    {
        return Event::where('is_active', true)->first() ?? Event::firstOrFail();
    }

    public function index(Request $request)
    {
        $event = $this->activeEvent();
        $user = Auth::user();
        $canSeeInternal = $user && ($user->hasKwardaPermission('kelola_operasional') || $user->hasKwardaPermission('lihat_penilaian_juri'));
        $forPublic = ! $canSeeInternal;
        $competitions = $this->papanSkorService->buildForEvent($event, $forPublic);
        $overall = $this->papanSkorService->buildOverallStandings($event, $forPublic);

        $checkins = CompetitionCheckin::with(['competition', 'team.kwarcab', 'participant', 'officer'])
            ->whereHas('competition', fn ($q) => $q->where('event_id', $event->id))
            ->latest('checked_in_at')
            ->limit(30)
            ->get();

        $protests = ScoreProtest::with(['competition', 'team.kwarcab', 'submitter', 'resolver'])
            ->where('event_id', $event->id)
            ->latest()
            ->get();

        $teams = Team::with(['kwarcab', 'advisor'])
            ->where('event_id', $event->id)
            ->orderBy('kwarcab_id')
            ->orderBy('gender')
            ->get();

        $officers = User::whereIn('role', [...User::STAFF_ROLES, 'admin_it'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'role', 'position', 'assigned_post', 'phone']);

        $activeTab = in_array($request->query('tab'), ['lomba', 'checkin', 'protes', 'operasional'], true)
            ? $request->query('tab')
            : 'lomba';

        return view('panitia.operasional', [
            'activeEvent' => $event,
            'competitions' => $competitions,
            'overall' => $overall,
            'checkins' => $checkins,
            'protests' => $protests,
            'teams' => $teams,
            'officers' => $officers,
            'activeTab' => $activeTab,
        ]);
    }

    public function ubahEmbargo(Competition $competition)
    {
        $this->pastikanHakAksesKwarda('kelola_operasional');

        $newState = ! (bool) $competition->is_embargoed;
        $competition->update(['is_embargoed' => $newState]);
        $this->papanSkorService->invalidateCache($competition->event_id);

        $this->notifikasiService->catatLog(
            'toggle_embargo_lomba',
            Auth::user()->name.($newState ? ' mengaktifkan embargo publikasi skor ' : ' membuka kembali publikasi skor ').$competition->code.' ('.$competition->name.').',
            'berhasil',
            Competition::class,
            $competition->id
        );

        return back()->with('success', $newState
            ? 'Skor '.$competition->code.' ditahan (Embargo) dari tampilan publik.'
            : 'Publikasi skor '.$competition->code.' dibuka kembali ke papan skor.');
    }

    public function simpanCheckin(Request $request)
    {
        $this->pastikanHakAksesKwarda('kelola_operasional');

        $event = $this->activeEvent();
        $validated = $request->validate([
            'competition_id' => ['required', 'integer', Rule::exists('competitions', 'id')],
            'qr_or_code' => ['required', 'string', 'max:64'],
            'note' => ['nullable', 'string', 'max:200'],
        ]);

        $comp = Competition::findOrFail($validated['competition_id']);
        $rawCode = strtoupper(trim($validated['qr_or_code']));

        $participant = Participant::with('team.kwarcab')
            ->whereHas('team', fn ($q) => $q->where('event_id', $event->id))
            ->where(function ($q) use ($rawCode) {
                $q->whereRaw('UPPER(participant_number) = ?', [$rawCode]);
                if (ctype_digit($rawCode)) {
                    $q->orWhere('id', (int) $rawCode);
                }
            })
            ->first();

        $team = $participant?->team;

        if (! $participant) {
            $team = Team::with('kwarcab')
                ->where('event_id', $event->id)
                ->whereRaw('UPPER(code) = ?', [$rawCode])
                ->first();
        }

        if (! $team) {
            $this->notifikasiService->catatLog(
                'checkin_pos_ditolak',
                'Check-in pos '.$comp->code.' ditolak: kode "'.$rawCode.'" tidak terdaftar.',
                'error',
                Competition::class,
                $comp->id
            );

            $errMsg = 'Kode "'.$rawCode.'" tidak ditemukan pada daftar kontingen LT-IV Aceh.';

            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $errMsg], 422);
            }

            return back()->with('error', $errMsg);
        }

        if ($participant) {
            if ($participant->slot_type !== 'inti') {
                $message = 'Peserta masih terdaftar sebagai cadangan. Kwarcab perlu menetapkannya ke slot inti terlebih dahulu.';
                if ($request->expectsJson()) {
                    return response()->json(['ok' => false, 'message' => $message], 422);
                }

                return back()->with('error', $message);
            }

            if ($participant->stage1_status === 'diganti_cadangan' || $participant->stage1_status === 'ditolak') {
                $this->notifikasiService->catatLog(
                    'checkin_pos_antijoki_ditolak',
                    'Check-in pos '.$comp->code.' ditolak (Anti-Joki): '.$participant->full_name.' berstatus '.$participant->stage1_status.'.',
                    'error',
                    Participant::class,
                    $participant->id
                );

                $errMsg = 'DITOLAK (Anti-Joki): Peserta '.$participant->full_name.' berstatus "'.$participant->stage1_status.'" dan tidak berhak memasuki pos lomba.';
                if ($request->expectsJson()) {
                    return response()->json(['ok' => false, 'message' => $errMsg], 422);
                }

                return back()->with('error', $errMsg);
            }
            if ($participant->stage2_status !== 'sah_fisik') {
                $this->notifikasiService->catatLog(
                    'checkin_pos_belum_daftar_ulang',
                    'Check-in pos '.$comp->code.' ditolak: '.$participant->full_name.' belum Daftar Ulang Fisik Hari-H.',
                    'error',
                    Participant::class,
                    $participant->id
                );

                $errMsg = 'DITOLAK (Anti-Joki): Peserta '.$participant->full_name.' belum menyelesaikan Daftar Ulang Fisik Hari-H di Posko Pidie.';
                if ($request->expectsJson()) {
                    return response()->json(['ok' => false, 'message' => $errMsg], 422);
                }

                return back()->with('error', $errMsg);
            }
        } else {
            if (! in_array($team->registration_status, ['tahap_1_sah', 'tahap_2_sah'], true)) {
                $errMsg = 'DITOLAK (Anti-Joki): Regu '.$team->code.' belum terverifikasi sah untuk bertanding.';
                if ($request->expectsJson()) {
                    return response()->json(['ok' => false, 'message' => $errMsg], 422);
                }

                return back()->with('error', $errMsg);
            }
        }

        $checkin = CompetitionCheckin::updateOrCreate(
            [
                'competition_id' => $comp->id,
                'team_id' => $team->id,
                'participant_id' => $participant?->id,
            ],
            [
                'checked_in_by' => Auth::id(),
                'checked_in_at' => now(),
                'status' => 'hadir',
                'note' => trim((string) ($validated['note'] ?? '')) ?: null,
            ]
        );

        $targetName = $participant
            ? $participant->full_name.' ('.$team->code.')'
            : 'Regu '.$team->code.' ('.$this->statusPendaftaranService->teamDisplayName($team).')';

        $this->notifikasiService->catatLog(
            'checkin_pos_lomba',
            Auth::user()->name.' memvalidasi absensi hadir '.$targetName.' pada pos '.$comp->code.' ('.$comp->name.').',
            'berhasil',
            Competition::class,
            $comp->id
        );

        $successMsg = 'Check-In Pos '.$comp->code.' sah: '.$targetName.' hadir bertanding.';
        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $successMsg,
                'checkin_id' => $checkin->id,
            ]);
        }

        return redirect()
            ->route('panitia.monitoring.index', ['tab' => 'checkin'])
            ->with('success', $successMsg);
    }

    public function putuskanProtes(Request $request, ScoreProtest $protest)
    {
        $this->pastikanHakAksesKwarda('kelola_operasional');

        $validated = $request->validate([
            'decision' => ['required', Rule::in(['diterima', 'ditolak'])],
            'resolution_note' => ['required', 'string', 'min:5', 'max:400'],
        ]);

        $protest->update([
            'status' => $validated['decision'],
            'resolved_by' => Auth::id(),
            'resolved_at' => now(),
            'resolution_note' => $validated['resolution_note'],
        ]);

        if ($protest->competition) {
            ScoreRevision::create([
                'competition_id' => $protest->competition_id,
                'team_id' => $protest->team_id,
                'changed_by' => Auth::id(),
                'action_type' => 'protest_resolution',
                'reason' => strtoupper($validated['decision']).': '.$validated['resolution_note'],
                'evidence_path' => $protest->evidence_path,
            ]);
            $this->papanSkorService->invalidateCache($protest->competition->event_id);
        }

        $kwName = $this->statusPendaftaranService->kwarcabTitle($protest->team?->kwarcab?->name);
        $this->notifikasiService->catatLog(
            'keputusan_protes_nilai',
            Auth::user()->name.' memutuskan protes nilai '.$kwName.' pada '.$protest->competition?->code.': '.strtoupper($validated['decision']).' ('.$validated['resolution_note'].').',
            $validated['decision'] === 'ditolak' ? 'error' : 'berhasil',
            ScoreProtest::class,
            $protest->id
        );

        return redirect()
            ->route('panitia.monitoring.index', ['tab' => 'protes'])
            ->with('success', 'Keputusan Dewan Hakim atas protes '.$kwName.' berhasil disimpan.');
    }

    public function simpanOperasionalRegu(Request $request, Team $team)
    {
        $this->pastikanHakAksesKwarda('kelola_operasional', 'kelola_administrasi');

        $validated = $request->validate([
            'arrival_status' => ['required', Rule::in(['belum_tiba', 'dalam_perjalanan', 'tiba_posko', 'siap_lomba'])],
            'accommodation_block' => ['nullable', 'string', 'max:100'],
            'camp_plot' => ['nullable', 'string', 'max:40'],
            'emergency_contact_name' => ['nullable', 'string', 'max:120'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:30'],
            'health_notes' => ['nullable', 'string', 'max:600'],
        ]);

        $team->update([
            'arrival_status' => $validated['arrival_status'],
            'arrived_at' => in_array($validated['arrival_status'], ['tiba_posko', 'siap_lomba'], true)
                ? ($team->arrived_at ?? now())
                : null,
            'accommodation_block' => ($validated['accommodation_block'] ?? null) ?: null,
            'camp_plot' => ($validated['camp_plot'] ?? null) ?: $team->camp_plot,
            'emergency_contact_name' => ($validated['emergency_contact_name'] ?? null) ?: null,
            'emergency_contact_phone' => ($validated['emergency_contact_phone'] ?? null) ?: null,
            'health_notes' => ($validated['health_notes'] ?? null) ?: null,
        ]);

        $kwTitle = $this->statusPendaftaranService->kwarcabTitle($team->kwarcab?->name);
        $this->notifikasiService->catatLog(
            'operasional_regu_hari_h',
            Auth::user()->name.' memperbarui status kedatangan, akomodasi & kontak darurat '.$kwTitle.' ('.$team->code.'): '.strtoupper(str_replace('_', ' ', $validated['arrival_status'])).'.',
            'berhasil',
            Team::class,
            $team->id
        );

        return redirect()
            ->route('panitia.monitoring.index', ['tab' => 'operasional'])
            ->with('success', 'Data operasional kedatangan & kesehatan '.$team->code.' diperbarui.');
    }

    public function eksporResultBookCsv()
    {
        $this->pastikanHakAksesKwarda('kelola_operasional', 'lihat_penilaian_juri');

        $event = $this->activeEvent();
        $overall = $this->papanSkorService->buildOverallStandings($event, false);
        $competitions = $this->papanSkorService->buildForEvent($event, false);

        $filename = 'official-result-book-lt4-aceh-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($overall, $competitions) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['=== KLASEMEN UMUM & MEDALI LT-IV ACEH ===']);
            fputcsv($out, ['Kategori', 'Peringkat', 'Regu', 'Kwarcab', 'Sekolah', 'Emas (Juara 1)', 'Perak (Juara 2)', 'Perunggu (Juara 3)', 'Total Poin', 'Rata-Rata Skor', 'Predikat']);

            foreach (['putra' => 'Putra', 'putri' => 'Putri'] as $gk => $gl) {
                foreach ($overall['standings'][$gk] as $row) {
                    fputcsv($out, [
                        $gl,
                        $row['rank'],
                        $row['team_name'],
                        $row['kwarcab_title'],
                        $row['school_name'],
                        $row['gold'],
                        $row['silver'],
                        $row['bronze'],
                        $row['points'],
                        $row['average_score'],
                        $row['predicate'],
                    ]);
                }
            }

            fputcsv($out, []);
            fputcsv($out, ['=== HASIL DETAIL PER MATA LOMBA ===']);
            fputcsv($out, ['Kode Lomba', 'Nama Lomba', 'Hari', 'Kategori', 'Regu', 'Peringkat', 'Skor Akhir', 'Penalti', 'Status DQ']);

            foreach ($competitions as $c) {
                foreach (['putra' => 'Putra', 'putri' => 'Putri'] as $gk => $gl) {
                    foreach ($c['standings'][$gk] as $row) {
                        fputcsv($out, [
                            $c['code'],
                            $c['name'],
                            $c['day_number'],
                            $gl,
                            $row['display_name'],
                            $row['rank'] ?? '-',
                            $row['public_final_score'] ?? 'Belum Lengkap',
                            $row['total_penalty'],
                            $row['is_disqualified'] ? 'DQ' : 'Normal',
                        ]);
                    }
                }
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
