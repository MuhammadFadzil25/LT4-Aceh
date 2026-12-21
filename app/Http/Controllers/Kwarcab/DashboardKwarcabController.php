<?php

namespace App\Http\Controllers\Kwarcab;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Services\Administrasi\IdentitasKontingenService;
use App\Services\Administrasi\PendaftaranReguService;
use App\Services\Notifikasi\NotifikasiSistemService;
use App\Services\Perlombaan\JadwalLombaService;
use Illuminate\Support\Facades\Auth;

class DashboardKwarcabController extends Controller
{
    public function __construct(
        private readonly IdentitasKontingenService $identitasKontingenService,
        private readonly PendaftaranReguService $pendaftaranReguService,
        private readonly JadwalLombaService $jadwalLombaService,
        private readonly NotifikasiSistemService $notifikasiSistemService,
    ) {}

    private function activeEvent(): Event
    {
        return Event::where('is_active', true)->first() ?? Event::firstOrFail();
    }

    public function index()
    {
        $ctx = $this->pendaftaranReguService->muatKonteksKwarcab(Auth::user(), $this->activeEvent());
        $event = $ctx['event'];
        $kwarcab = $ctx['kwarcab'];
        $teams = $ctx['teams'];
        $kontingenDocs = $ctx['kontingenDocs'];
        $pinkoncabData = $ctx['pinkoncabData'];

        $putraData = $this->pendaftaranReguService->formatTeamData($teams->get('putra'), $event, $kontingenDocs);
        $putriData = $this->pendaftaranReguService->formatTeamData($teams->get('putri'), $event, $kontingenDocs);

        $kontingenTotal = count($kontingenDocs);
        $kontingenUploaded = collect($kontingenDocs)->filter(fn ($d) => ! empty($d['file_path']))->count();
        $kontingenChecked = collect($kontingenDocs)->whereIn('status', ['valid', 'tolak'])->count();

        $pinkTotal = (int) (($pinkoncabData['putra']['summary']['total'] ?? 0) + ($pinkoncabData['putri']['summary']['total'] ?? 0));
        $pinkUploaded = (int) (($pinkoncabData['putra']['summary']['uploaded'] ?? 0) + ($pinkoncabData['putri']['summary']['uploaded'] ?? 0));
        $pinkChecked = (int) (($pinkoncabData['putra']['summary']['checked'] ?? 0) + ($pinkoncabData['putri']['summary']['checked'] ?? 0));

        $uploadedDocs = (($putraData['uploaded_docs'] ?? 0) + ($putriData['uploaded_docs'] ?? 0)) - ($putraData && $putriData ? $kontingenUploaded : 0) + $pinkUploaded;
        $expectedDocs = (($putraData['total_docs'] ?? 0) + ($putriData['total_docs'] ?? 0)) - ($putraData && $putriData ? $kontingenTotal : 0) + $pinkTotal;
        $checkedDocs = (($putraData['checked_docs'] ?? 0) + ($putriData['checked_docs'] ?? 0)) - ($putraData && $putriData ? $kontingenChecked : 0) + $pinkChecked;

        $rejectedItems = collect()
            ->merge(collect($kontingenDocs)->where('stage2_status', 'tidak_sesuai')->map(fn ($d) => [
                'scope' => 'Data Kwarcab',
                'label' => $d['doc_label'],
                'note' => $d['stage2_note'] ?: 'Berkas fisik perlu ditindaklanjuti.',
                'url' => route('kwarcab.data.index'),
            ]))
            ->merge(collect($kontingenDocs)->where('status', 'tolak')->map(fn ($d) => [
                'scope' => 'Data Kwarcab',
                'label' => $d['doc_label'],
                'note' => $d['note'],
                'url' => route('kwarcab.data.index'),
            ]))
            ->merge(collect($pinkoncabData['putra']['docs'] ?? [])->where('status', 'tolak')->map(fn ($d) => [
                'scope' => 'Pinkoncab Putra',
                'label' => $d['doc_label'],
                'note' => $d['note'],
                'url' => route('kwarcab.pinkoncab.index', ['tab' => 'putra']),
            ]))
            ->merge(collect($pinkoncabData['putri']['docs'] ?? [])->where('status', 'tolak')->map(fn ($d) => [
                'scope' => 'Pinkoncab Putri',
                'label' => $d['doc_label'],
                'note' => $d['note'],
                'url' => route('kwarcab.pinkoncab.index', ['tab' => 'putri']),
            ]))
            ->merge(($putraData['rejected_docs'] ?? collect())->map(fn ($d) => [
                'scope' => 'Regu Putra',
                'participant_name' => $d['participant_name'] ?? null,
                'label' => $d['doc_label'],
                'note' => $d['note'],
                'url' => ($d['tahap'] ?? 3) === 2
                    ? route('kwarcab.bindamping.index', ['tab' => 'putra'])
                    : route('kwarcab.pendaftaran.regu', array_filter([
                        'gender' => 'putra',
                        'peserta' => $d['participant_id'],
                    ])),
            ]))
            ->merge(($putriData['rejected_docs'] ?? collect())->map(fn ($d) => [
                'scope' => 'Regu Putri',
                'participant_name' => $d['participant_name'] ?? null,
                'label' => $d['doc_label'],
                'note' => $d['note'],
                'url' => ($d['tahap'] ?? 3) === 2
                    ? route('kwarcab.bindamping.index', ['tab' => 'putri'])
                    : route('kwarcab.pendaftaran.regu', array_filter([
                        'gender' => 'putri',
                        'peserta' => $d['participant_id'],
                    ])),
            ]))
            ->values();

        $rundown = $this->jadwalLombaService->susunRundownHarian($event, false);
        $notifications = $this->notifikasiSistemService->daftarUntukKwarcab($kwarcab->id, 10);
        $unreadNotificationsCount = $this->notifikasiSistemService->hitungBelumDibacaKwarcab($kwarcab->id);
        $fiveSteps = $this->pendaftaranReguService->buildFiveStepOverview($kwarcab, $event, $kontingenDocs, $putraData, $putriData, $pinkoncabData);

        return view('kwarcab.dashboard', [
            'user' => $ctx['user'],
            'activeEvent' => $event,
            'kwarcab' => $kwarcab,
            'cleanName' => $ctx['cleanName'],
            'kwarcabTitle' => $ctx['kwarcabTitle'],
            'window' => $ctx['window'],
            'todayLabel' => now()->timezone('Asia/Jakarta')->translatedFormat('l, d F Y'),
            'fiveSteps' => $fiveSteps,
            'agendaDays' => $rundown['agendaDays'],
            'activeAgendaDay' => $rundown['activeAgendaDay'],
            'isEventDay' => $rundown['isEventDay'],
            'putraData' => $putraData,
            'putriData' => $putriData,
            'rejectedItems' => $rejectedItems,
            'notifications' => $notifications,
            'unreadNotificationsCount' => $unreadNotificationsCount,
            'stats' => [
                'putra_count' => $putraData['participants_count'] ?? 0,
                'putra_max' => 8,
                'putri_count' => $putriData['participants_count'] ?? 0,
                'putri_max' => 8,
                'uploaded_docs' => max(0, $uploadedDocs),
                'expected_docs' => max(0, $expectedDocs),
                'checked_docs' => max(0, $checkedDocs),
            ],
            'minAge' => $event->min_age_years ?? 11,
            'maxAge' => $event->max_age_years ?? 15,
        ]);
    }

    public function tandaiSemuaDibaca()
    {
        $kwarcab = $this->identitasKontingenService->resolveKwarcabForUser(Auth::user());
        $this->notifikasiSistemService->tandaiDibacaKwarcab($kwarcab->id);

        return back()->with('success', 'Semua notifikasi telah ditandai dibaca.');
    }
}
