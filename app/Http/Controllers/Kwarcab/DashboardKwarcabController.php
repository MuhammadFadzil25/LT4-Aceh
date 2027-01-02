<?php

namespace App\Http\Controllers\Kwarcab;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Services\Administrasi\IdentitasKontingenService;
use App\Services\Administrasi\PendaftaranReguService;
use App\Services\Notifikasi\NotifikasiSistemService;
use App\Services\Perlombaan\JadwalLombaService;
use App\Services\Perlombaan\PapanSkorService;
use Illuminate\Support\Facades\Auth;

class DashboardKwarcabController extends Controller
{
    public function __construct(
        private readonly IdentitasKontingenService $identitasKontingenService,
        private readonly PendaftaranReguService $pendaftaranReguService,
        private readonly JadwalLombaService $jadwalLombaService,
        private readonly PapanSkorService $papanSkorService,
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

        $isPostRegistration = $event->registration_close_at !== null
            && now('Asia/Jakarta')->gt($event->registration_close_at->copy()->timezone('Asia/Jakarta'));

        // 6-step Registration Stepper (selama masa pendaftaran)
        $kwBioDone = filled($kwarcab->chairperson_name)
            && filled($kwarcab->secretary_name)
            && filled($kwarcab->contact_person)
            && filled($kwarcab->contact_phone);
        $kwDone = $kwBioDone && $kontingenTotal > 0 && $kontingenUploaded >= $kontingenTotal;
        $kwStarted = $kwBioDone || $kontingenUploaded > 0;

        $putraTeam = $putraData['model'] ?? null;
        $putriTeam = $putriData['model'] ?? null;
        $schoolFilledCount = (int) (filled($putraTeam?->school_name) && filled($putraTeam?->school_gudep_number))
            + (int) (filled($putriTeam?->school_name) && filled($putriTeam?->school_gudep_number));
        $schoolDocsUploaded = (int) (($putraData['regu_docs_summary']['uploaded'] ?? 0) + ($putriData['regu_docs_summary']['uploaded'] ?? 0));
        $schoolDocsTotal = (int) (($putraData['regu_docs_summary']['total'] ?? 0) + ($putriData['regu_docs_summary']['total'] ?? 0));
        $schoolDone = $schoolFilledCount === 2 && ($schoolDocsTotal === 0 || $schoolDocsUploaded >= $schoolDocsTotal);
        $schoolStarted = $schoolFilledCount > 0 || $schoolDocsUploaded > 0;

        $advPutraUp = (int) ($putraData['advisor_summary']['uploaded'] ?? 0);
        $advPutraTot = (int) ($putraData['advisor_summary']['total'] ?? 4);
        $advPutriUp = (int) ($putriData['advisor_summary']['uploaded'] ?? 0);
        $advPutriTot = (int) ($putriData['advisor_summary']['total'] ?? 4);
        $advTotalUp = $advPutraUp + $advPutriUp;
        $advTotalAll = $advPutraTot + $advPutriTot;
        $advBioCount = (int) ((bool) ($putraData['advisor'] ?? null)) + (int) ((bool) ($putriData['advisor'] ?? null));
        $advDone = $advBioCount === 2 && $advTotalAll > 0 && $advTotalUp >= $advTotalAll;
        $advStarted = $advBioCount > 0 || $advTotalUp > 0;

        $pinkBioCount = (int) (! empty($pinkoncabData['putra']['bio_saved'])) + (int) (! empty($pinkoncabData['putri']['bio_saved']));
        $pinkDone = $pinkBioCount === 2 && $pinkTotal > 0 && $pinkUploaded >= $pinkTotal;
        $pinkStarted = $pinkBioCount > 0 || $pinkUploaded > 0;

        $putraCount = (int) ($putraData['participants_count'] ?? 0);
        $putriCount = (int) ($putriData['participants_count'] ?? 0);
        $studentCount = $putraCount + $putriCount;
        $studentDocsUploaded = (int) collect([$putraData, $putriData])
            ->filter()
            ->flatMap(fn ($td) => $td['participants'] ?? [])
            ->sum('uploaded_docs');
        $studentDocsTotal = (int) collect([$putraData, $putriData])
            ->filter()
            ->flatMap(fn ($td) => $td['participants'] ?? [])
            ->sum('total_docs');
        $studentsDone = $putraCount >= 8 && $putriCount >= 8 && $studentDocsTotal > 0 && $studentDocsUploaded >= $studentDocsTotal;
        $studentsStarted = $studentCount > 0;

        $putraSubmitted = $putraTeam && $putraTeam->registration_status !== 'draft';
        $putriSubmitted = $putriTeam && $putriTeam->registration_status !== 'draft';
        $submittedCount = (int) $putraSubmitted + (int) $putriSubmitted;
        $submitDone = $submittedCount === 2;
        $submitStarted = $submittedCount > 0;

        $stepStatus = fn (bool $done, bool $started): string => $done ? 'selesai' : ($started ? 'proses' : 'belum');

        $registrationStepper = [
            [
                'step' => '01',
                'title' => 'Data Kwarcab',
                'meta' => $kontingenUploaded.'/'.$kontingenTotal.' berkas',
                'status' => $stepStatus($kwDone, $kwStarted),
                'url' => route('kwarcab.data.index'),
            ],
            [
                'step' => '02',
                'title' => 'Data Sekolah / Regu',
                'meta' => $schoolFilledCount.'/2 sekolah'.($schoolDocsTotal > 0 ? ' · '.$schoolDocsUploaded.'/'.$schoolDocsTotal.' dok' : ''),
                'status' => $stepStatus($schoolDone, $schoolStarted),
                'url' => route('kwarcab.pendaftaran.regu', 'putra'),
            ],
            [
                'step' => '03',
                'title' => 'Data Bindamping',
                'meta' => $advBioCount.'/2 bio · '.$advTotalUp.'/'.$advTotalAll.' berkas',
                'status' => $stepStatus($advDone, $advStarted),
                'url' => route('kwarcab.bindamping.index'),
            ],
            [
                'step' => '04',
                'title' => 'Data Pinkoncab',
                'meta' => $pinkBioCount.'/2 bio · '.$pinkUploaded.'/'.$pinkTotal.' berkas',
                'status' => $stepStatus($pinkDone, $pinkStarted),
                'url' => route('kwarcab.pinkoncab.index'),
            ],
            [
                'step' => '05',
                'title' => 'Data Siswa & Berkas',
                'meta' => $studentCount.'/16 siswa'.($studentDocsTotal > 0 ? ' · '.$studentDocsUploaded.'/'.$studentDocsTotal.' berkas' : ''),
                'status' => $stepStatus($studentsDone, $studentsStarted),
                'url' => route('kwarcab.pendaftaran.regu', 'putra'),
            ],
            [
                'step' => '06',
                'title' => 'Submit Pendaftaran',
                'meta' => $submittedCount.'/2 regu disubmit',
                'status' => $stepStatus($submitDone, $submitStarted),
                'url' => route('kwarcab.pendaftaran.regu', $putraSubmitted && ! $putriSubmitted ? 'putri' : 'putra'),
            ],
        ];

        // Capaian & Penghargaan Lomba otomatis by sistem (hanya yang sudah selesai dinilai & tidak diembargo)
        $awardSummary = [
            'putra' => ['gold_count' => 0, 'silver_count' => 0, 'bronze_count' => 0, 'completed_count' => 0, 'items' => []],
            'putri' => ['gold_count' => 0, 'silver_count' => 0, 'bronze_count' => 0, 'completed_count' => 0, 'items' => []],
        ];

        if ($isPostRegistration) {
            $competitions = $this->papanSkorService->buildForEvent($event, true);
            $teamIds = [
                'putra' => $putraTeam?->id,
                'putri' => $putriTeam?->id,
            ];

            foreach ($competitions as $comp) {
                if (! empty($comp['is_embargoed'])) {
                    continue;
                }

                $dayLabel = (int) ($comp['day_number'] ?? 0) === 0 ? 'H-1' : 'Hari '.$comp['day_number'];

                foreach (['putra', 'putri'] as $gKey) {
                    $myTeamId = $teamIds[$gKey];
                    if (! $myTeamId) {
                        continue;
                    }

                    $row = collect($comp['standings'][$gKey] ?? [])
                        ->first(fn ($r) => (int) ($r['team_id'] ?? 0) === (int) $myTeamId);

                    if (! $row || empty($row['all_judges_submitted']) || $row['rank'] === null) {
                        continue;
                    }

                    $rank = (int) $row['rank'];
                    $medal = match ($rank) {
                        1 => 'Juara 1 (Emas)',
                        2 => 'Juara 2 (Perak)',
                        3 => 'Juara 3 (Perunggu)',
                        default => null,
                    };

                    $awardSummary[$gKey]['completed_count']++;
                    if ($rank === 1) {
                        $awardSummary[$gKey]['gold_count']++;
                    } elseif ($rank === 2) {
                        $awardSummary[$gKey]['silver_count']++;
                    } elseif ($rank === 3) {
                        $awardSummary[$gKey]['bronze_count']++;
                    }

                    $awardSummary[$gKey]['items'][] = [
                        'code' => $comp['code'],
                        'name' => $comp['name'],
                        'rank' => $rank,
                        'medal' => $medal,
                        'score' => $row['public_final_score'] !== null ? number_format((float) $row['public_final_score'], 2) : '-',
                        'day_label' => $dayLabel,
                        'is_tied' => (bool) ($row['is_tied'] ?? false),
                    ];
                }
            }
        }

        $rundown = $this->jadwalLombaService->susunRundownHarian($event, false);
        $notifications = $this->notifikasiSistemService->daftarUntukKwarcab($kwarcab->id, 10);
        $unreadNotificationsCount = $this->notifikasiSistemService->hitungBelumDibacaKwarcab($kwarcab->id);

        return view('kwarcab.dashboard', [
            'user' => $ctx['user'],
            'activeEvent' => $event,
            'kwarcab' => $kwarcab,
            'cleanName' => $ctx['cleanName'],
            'kwarcabTitle' => $ctx['kwarcabTitle'],
            'window' => $ctx['window'],
            'todayLabel' => now()->timezone('Asia/Jakarta')->translatedFormat('l, d F Y'),
            'isPostRegistration' => $isPostRegistration,
            'registrationStepper' => $registrationStepper,
            'awardSummary' => $awardSummary,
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
                'gold_total' => $awardSummary['putra']['gold_count'] + $awardSummary['putri']['gold_count'],
                'silver_total' => $awardSummary['putra']['silver_count'] + $awardSummary['putri']['silver_count'],
                'bronze_total' => $awardSummary['putra']['bronze_count'] + $awardSummary['putri']['bronze_count'],
                'completed_total' => $awardSummary['putra']['completed_count'] + $awardSummary['putri']['completed_count'],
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
