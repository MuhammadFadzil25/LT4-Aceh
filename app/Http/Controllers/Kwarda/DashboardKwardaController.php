<?php

namespace App\Http\Controllers\Kwarda;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Competition;
use App\Models\Event;
use App\Models\Kwarcab;
use App\Models\KwardaNotification;
use App\Models\NewsPost;
use App\Models\RegistrationAppeal;
use App\Models\ScoreProtest;
use App\Models\Team;
use App\Models\User;
use App\Services\Administrasi\IdentitasKontingenService;
use App\Services\Notifikasi\NotifikasiSistemService;
use App\Services\Perlombaan\JadwalLombaService;
use Illuminate\Support\Facades\Auth;

class DashboardKwardaController extends Controller
{
    public function __construct(
        private readonly IdentitasKontingenService $statusPendaftaranService,
        private readonly JadwalLombaService $jadwalLombaService,
        private readonly NotifikasiSistemService $notifikasiSistemService,
    ) {}

    public function index()
    {
        $event = Event::where('is_active', true)->first() ?? Event::firstOrFail();
        $user = Auth::user();

        $teams = Team::with(['kwarcab', 'participants'])
            ->where('event_id', $event->id)
            ->orderBy('order_number')
            ->orderBy('id')
            ->get();

        $competitions = Competition::with(['judgeAssignments.user', 'scores'])
            ->where('event_id', $event->id)
            ->orderBy('day_number')
            ->orderBy('start_at')
            ->get();

        $lateCompetitions = $competitions->where('status', 'eskalasi_telat')->values();

        $notifications = $this->notifikasiSistemService->daftarUntukKwarda(25)
            ->map(function (KwardaNotification $n) {
                return [
                    'id' => $n->id,
                    'category' => $n->category,
                    'title' => $n->title,
                    'message' => $n->message,
                    'target_url' => $n->target_url,
                    'actor_name' => $n->actor_name ?: $n->actor?->name,
                    'is_read' => (bool) $n->is_read,
                    'time_label' => $n->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y · H:i').' WIB',
                ];
            })
            ->values()
            ->all();

        $unreadNotificationsCount = $this->notifikasiSistemService->hitungBelumDibacaKwarda();
        $verifiedTeams = $teams->whereIn('registration_status', ['tahap_1_sah', 'tahap_2_sah'])->count();
        $completedCompetitions = $competitions->where('status', 'selesai')->count();
        $submittedKwarcabs = $teams
            ->whereNotNull('locked_at')
            ->whereIn('registration_status', ['terkunci', 'tahap_1_sah', 'tahap_2_sah'])
            ->pluck('kwarcab_id')
            ->unique()
            ->count();
        $totalKwarcabs = Kwarcab::count();
        $arrivedTeams = $teams->whereIn('arrival_status', ['tiba_posko', 'siap_lomba'])->count();
        $staffCount = User::whereIn('role', User::STAFF_ROLES)->where('is_active', true)->count();
        $canViewScores = $user->hasKwardaPermission('lihat_penilaian_juri');
        $pendingAppealsList = RegistrationAppeal::with(['team.kwarcab'])
            ->where('event_id', $event->id)
            ->where('status', 'menunggu')
            ->latest()
            ->get();
        $pendingProtestsList = ScoreProtest::with(['competition', 'team.kwarcab'])
            ->where('event_id', $event->id)
            ->where('status', 'menunggu')
            ->latest()
            ->get();

        $stats = [
            'total_teams' => $teams->count(),
            'verified_teams' => $verifiedTeams,
            'pending_teams' => $teams->whereIn('registration_status', ['terkunci', 'tahap_1_revisi'])->count(),
            'draft_teams' => $teams->where('registration_status', 'draft')->count(),
            'total_kwarcabs' => $totalKwarcabs,
            'submitted_kwarcabs' => $submittedKwarcabs,
            'arrived_teams' => $arrivedTeams,
            'staff_count' => $staffCount,
            'pending_appeals' => $pendingAppealsList->count(),
            'pending_protests' => $pendingProtestsList->count(),
            'total_competitions' => $competitions->count(),
            'completed_competitions' => $completedCompetitions,
            'late_competitions' => $lateCompetitions->count(),
            'news_count' => NewsPost::where('event_id', $event->id)->count(),
            'verified_percent' => $teams->count() > 0 ? (int) round(($verifiedTeams / $teams->count()) * 100) : 0,
            'competitions_percent' => $competitions->count() > 0 ? (int) round(($completedCompetitions / $competitions->count()) * 100) : 0,
        ];

        $canManageJadwal = false;
        $rundown = $this->jadwalLombaService->susunRundownHarian($event, false);
        $agendaDays = $rundown['agendaDays'];
        $activeAgendaDay = $rundown['activeAgendaDay'];
        $isEventDay = $rundown['isEventDay'];

        $todayWib = now('Asia/Jakarta')->startOfDay();
        $eventStart = $event->start_date?->copy()->timezone('Asia/Jakarta')->startOfDay();
        $dayProgress = [];

        // Antrean Monitoring "Sedang Menunggu" (Nilai Juri, Protes/Sanggahan, Verifikasi Berkas)
        $pendingItems = [];
        $activeTeamsCount = $teams->whereNotNull('order_number')->count();
        foreach ($competitions as $comp) {
            $judgesTotal = max($comp->judgeAssignments->count(), (int) $comp->assigned_judges_count);
            $submittedScores = $comp->scores->whereIn('status', ['submitted', 'overridden']);
            $judgesCompleted = $submittedScores->pluck('judge_assignment_id')->unique()->count();
            $lockedLateCount = $comp->scores->where('status', 'locked_late')->count();
            $windowEndLabel = $comp->scoringWindowEndAt()?->timezone('Asia/Jakarta')->format('H:i');

            if ($comp->status === 'eskalasi_telat' || $lockedLateCount > 0) {
                $pendingItems[] = [
                    'id' => 'late-'.$comp->id,
                    'category' => 'nilai',
                    'priority' => 'tinggi',
                    'title' => $comp->code.' — '.$comp->name,
                    'detail' => ($lockedLateCount > 0 ? $lockedLateCount.' form juri terkunci terlambat' : 'Jendela input nilai terkunci').' · Menunggu eskalasi Admin IT',
                    'badge' => 'Jendela Terkunci',
                    'url' => $canViewScores ? route('kwarda.penilaian.index', ['lomba' => $comp->code]) : null,
                ];
            } elseif (in_array($comp->status, ['berlangsung', 'input_nilai'], true)) {
                $expectedCount = max(1, $activeTeamsCount) * max(1, $judgesTotal);
                if ($submittedScores->count() < $expectedCount || $judgesCompleted < $judgesTotal) {
                    $pendingItems[] = [
                        'id' => 'score-'.$comp->id,
                        'category' => 'nilai',
                        'priority' => 'sedang',
                        'title' => $comp->code.' — '.$comp->name,
                        'detail' => $judgesCompleted.'/'.$judgesTotal.' juri sudah input'.($windowEndLabel ? ' · batas '.$windowEndLabel.' WIB' : ''),
                        'badge' => 'Belum Input Nilai',
                        'url' => $canViewScores ? route('kwarda.penilaian.index', ['lomba' => $comp->code]) : null,
                    ];
                }
            }

            if ($comp->is_embargoed) {
                $pendingItems[] = [
                    'id' => 'embargo-'.$comp->id,
                    'category' => 'nilai',
                    'priority' => 'info',
                    'title' => $comp->code.' — '.$comp->name,
                    'detail' => 'Nilai ditahan sementara dari publik (menunggu pembukaan embargo).',
                    'badge' => 'Embargo Skor',
                    'url' => $canViewScores ? route('kwarda.penilaian.index', ['lomba' => $comp->code]) : null,
                ];
            }
        }

        foreach ($pendingProtestsList as $protest) {
            $kwTitle = $this->statusPendaftaranService->kwarcabTitle($protest->team?->kwarcab?->name);
            $pendingItems[] = [
                'id' => 'protest-'.$protest->id,
                'category' => 'protes',
                'priority' => 'tinggi',
                'title' => ($protest->competition?->code ?? 'Lomba').' · '.$kwTitle,
                'detail' => 'Menunggu keputusan Dewan Hakim atas protes nilai.',
                'badge' => 'Protes Nilai',
                'url' => $canViewScores ? route('kwarda.penilaian.index', ['lomba' => $protest->competition?->code]) : null,
            ];
        }

        foreach ($pendingAppealsList as $appeal) {
            $kwTitle = $this->statusPendaftaranService->kwarcabTitle($appeal->team?->kwarcab?->name);
            $pendingItems[] = [
                'id' => 'appeal-'.$appeal->id,
                'category' => 'protes',
                'priority' => 'sedang',
                'title' => 'Sanggahan · '.$kwTitle,
                'detail' => 'Menunggu peninjauan izin revisi pendaftaran regu.',
                'badge' => 'Sanggahan',
                'url' => route('kwarda.pendaftaran.index'),
            ];
        }

        foreach ($teams->whereIn('registration_status', ['terkunci', 'tahap_1_revisi'])->take(8) as $pendingTeam) {
            $kwTitle = $this->statusPendaftaranService->kwarcabTitle($pendingTeam->kwarcab?->name);
            $genderLabel = $pendingTeam->gender === 'putri' ? 'Putri' : 'Putra';
            $pendingItems[] = [
                'id' => 'team-'.$pendingTeam->id,
                'category' => 'berkas',
                'priority' => 'sedang',
                'title' => $kwTitle.' · Regu '.$genderLabel,
                'detail' => $pendingTeam->registration_status === 'tahap_1_revisi'
                    ? 'Menunggu perbaikan berkas / pengecekan ulang.'
                    : 'Sudah submit, menunggu verifikasi Tahap 1.',
                'badge' => 'Cek Berkas',
                'url' => null,
            ];
        }

        $priorityRank = ['tinggi' => 0, 'sedang' => 1, 'info' => 2];
        usort($pendingItems, fn (array $a, array $b) => ($priorityRank[$a['priority']] ?? 9) <=> ($priorityRank[$b['priority']] ?? 9));

        // Timeline Proses LT-IV Sampai Selesai
        $step1State = 'selesai';
        $step2State = ($totalKwarcabs > 0 && $submittedKwarcabs >= $totalKwarcabs) ? 'selesai' : 'berjalan';
        $step3State = ($teams->count() > 0 && $verifiedTeams >= $teams->count())
            ? 'selesai'
            : ($submittedKwarcabs > 0 ? 'berjalan' : 'mendatang');
        $step4State = ($teams->count() > 0 && $arrivedTeams >= $teams->count())
            ? 'selesai'
            : (($isEventDay || $verifiedTeams > 0) ? 'berjalan' : 'mendatang');
        $step5State = ($competitions->count() > 0 && $completedCompetitions >= $competitions->count())
            ? 'selesai'
            : ($isEventDay ? 'berjalan' : 'mendatang');

        $processTimeline = [
            [
                'num' => '01',
                'phase' => 'Persiapan',
                'title' => 'Rilis Juknis & Akun',
                'meta' => $totalKwarcabs.' Akun Kwarcab siap',
                'state' => $step1State,
                'url' => route('kwarda.pendaftaran.index'),
            ],
            [
                'num' => '02',
                'phase' => 'Pendaftaran',
                'title' => 'Pendaftaran Kontingen',
                'meta' => $submittedKwarcabs.'/'.$totalKwarcabs.' Kwarcab submit',
                'state' => $step2State,
                'url' => route('kwarda.pendaftaran.index'),
            ],
            [
                'num' => '03',
                'phase' => 'Administrasi',
                'title' => 'Verifikasi & Kunci Berkas',
                'meta' => $verifiedTeams.'/'.$teams->count().' Regu sah',
                'state' => $step3State,
                'url' => null,
            ],
            [
                'num' => '04',
                'phase' => 'Pra Hari-H',
                'title' => 'Kapling & Daftar Ulang',
                'meta' => $arrivedTeams.'/'.$teams->count().' Regu tiba',
                'state' => $step4State,
                'url' => route('kwarda.petugas.index'),
            ],
            [
                'num' => '05',
                'phase' => 'Hari-H',
                'title' => 'Pelaksanaan & Penetapan Juara',
                'meta' => $completedCompetitions.'/'.$competitions->count().' Lomba selesai',
                'state' => $step5State,
                'url' => $canViewScores ? route('kwarda.penilaian.index') : route('kwarda.publikasi.index'),
            ],
        ];

        $now = now();
        $isRegOpen = (! $event->registration_open_at || $now->gte($event->registration_open_at))
            && (! $event->registration_close_at || $now->lte($event->registration_close_at));
        $registrationWindowLabel = $isRegOpen ? 'Pendaftaran Dibuka' : 'Pendaftaran Ditutup';

        if ($isEventDay) {
            $countdownBadge = 'Hari-H Berlangsung';
        } elseif ($eventStart && $todayWib->lt($eventStart)) {
            $countdownBadge = 'H-'.((int) $todayWib->diffInDays($eventStart));
        } else {
            $countdownBadge = 'Selesai';
        }

        return view('kwarda.dashboard', [
            'user' => $user,
            'activeEvent' => $event,
            'stats' => $stats,
            'dayProgress' => $dayProgress,
            'canManageJadwal' => $canManageJadwal,
            'isEventDay' => $isEventDay,
            'countdownBadge' => $countdownBadge,
            'activeAgendaDay' => $activeAgendaDay,
            'agendaDays' => $agendaDays,
            'pendingItems' => $pendingItems,
            'processTimeline' => $processTimeline,
            'registrationWindowLabel' => $registrationWindowLabel,
            'activityFeed' => $this->activityFeed($event),
            'lateCompetitions' => $lateCompetitions,
            'notifications' => $notifications,
            'unreadNotificationsCount' => $unreadNotificationsCount,
        ]);
    }

    public function aktivitas()
    {
        $event = Event::where('is_active', true)->first() ?? Event::firstOrFail();

        return response()->json($this->activityFeed($event, request()->integer('before') ?: null));
    }

    private function activityFeed(Event $event, ?int $before = null): array
    {
        $submittedTeams = Team::with('kwarcab')
            ->where('event_id', $event->id)
            ->whereNotNull('locked_at')
            ->whereIn('registration_status', ['terkunci', 'tahap_1_sah', 'tahap_2_sah'])
            ->orderByDesc('locked_at')
            ->orderByDesc('id')
            ->get();

        $groupedByKwarcab = $submittedTeams->groupBy('kwarcab_id');

        $registrations = $submittedTeams
            ->unique('kwarcab_id')
            ->values()
            ->map(function (Team $team) use ($groupedByKwarcab) {
                $kwTeams = $groupedByKwarcab->get($team->kwarcab_id, collect());
                $genders = $kwTeams->pluck('gender')->unique()->values();
                $reguInfo = $genders->count() >= 2
                    ? 'Putra & Putri'
                    : ($genders->first() === 'putri' ? 'Regu Putri' : 'Regu Putra');
                $allStage2 = $kwTeams->every(fn (Team $t) => $t->registration_status === 'tahap_2_sah');
                $allSah = $kwTeams->every(fn (Team $t) => in_array($t->registration_status, ['tahap_1_sah', 'tahap_2_sah'], true));

                return [
                    'kwarcab_id' => $team->kwarcab_id,
                    'name' => $this->statusPendaftaranService->kwarcabTitle($team->kwarcab?->name),
                    'status' => 'Sudah submit',
                    'regu_info' => $reguInfo,
                    'verify_badge' => $allStage2 ? 'Lolos Lapangan' : ($allSah ? 'Lolos Administrasi' : 'Proses Verifikasi'),
                    'date' => $team->locked_at->timezone('Asia/Jakarta')->translatedFormat('d M Y · H:i').' WIB',
                    'url' => null,
                ];
            })->all();

        $excludedActions = ['login', 'logout', 'switch_role', 'ganti_peran', 'update_profil', 'ubah_sandi'];
        $logs = ActivityLog::with(['user' => fn ($query) => $query->withTrashed()])
            ->where(function ($query) {
                $query->whereNull('role')->orWhere('role', '!=', 'admin_it');
            })
            ->whereNotIn('action', $excludedActions)
            ->when($before, fn ($query) => $query->where('id', '<', $before))
            ->orderByDesc('id')
            ->limit(51)
            ->get();

        $hasMore = $logs->count() > 50;
        $activities = $logs->take(50)
            ->map(fn (ActivityLog $log) => [
                'id' => $log->id,
                'name' => $log->user?->name ?? 'Sistem',
                'role' => match ($log->role) {
                    'kwarda' => 'Kwarda',
                    'panitia', 'kwarda_panitia' => 'Panitia',
                    'juri' => 'Juri',
                    'kwarcab' => 'Kwarcab',
                    'admin_it' => 'Admin IT',
                    default => 'Sistem',
                },
                'activity' => $log->description,
                'time' => $log->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y · H:i').' WIB',
            ])->all();

        return compact('registrations', 'activities', 'hasMore');
    }

    public function tandaiSemuaDibaca()
    {
        $this->notifikasiSistemService->tandaiDibacaKwarda();

        return back()->with('success', 'Seluruh notifikasi Kwarda telah ditandai dibaca.');
    }
}
