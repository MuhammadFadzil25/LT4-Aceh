<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventSchedule;
use App\Models\Kwarcab;
use App\Models\NewsPost;
use App\Models\Team;
use App\Services\Perlombaan\JadwalLombaService;
use App\Services\Perlombaan\PapanSkorService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function __construct(
        private readonly PapanSkorService $papanSkorService,
        private readonly JadwalLombaService $jadwalLombaService,
    ) {}

    public function index(Request $request)
    {
        $activeEvent = Event::where('is_active', true)->first() ?? Event::firstOrFail();
        $allEvents = Event::orderByDesc('is_active')->orderBy('start_date')->get();

        $allScoreboard = collect($this->papanSkorService->buildForEvent($activeEvent));
        $generalSchedules = EventSchedule::where('event_id', $activeEvent->id)
            ->orderBy('day_number')
            ->orderBy('start_at')
            ->orderBy('sort_order')
            ->get();

        $scheduleDays = $this->jadwalLombaService->susunAgendaEmpatHari(
            $activeEvent,
            $allScoreboard->all(),
            $generalSchedules,
        );
        $scheduleSpan = $this->jadwalLombaService->rentangTanggal($scheduleDays);
        $totalAgendaItems = (int) collect($scheduleDays)->sum('total_count');
        $scheduleNotice = $activeEvent->publicNoticeFor('jadwal', $totalAgendaItems === 0);

        $newsPosts = NewsPost::with('competition')
            ->where('event_id', $activeEvent->id)
            ->orderByDesc('published_at')
            ->limit(12)
            ->get();
        $newsNotice = $activeEvent->publicNoticeFor('berita', $newsPosts->isEmpty());

        $kwarcabsCount = Kwarcab::count();
        $kotaCount = Kwarcab::where('region_type', 'kota')->count();
        $kabupatenCount = Kwarcab::where('region_type', 'kabupaten')->count();
        $totalTeams = Team::where('event_id', $activeEvent->id)->count();
        $putraTeamsCount = Team::where('event_id', $activeEvent->id)->where('gender', 'putra')->count();
        $putriTeamsCount = Team::where('event_id', $activeEvent->id)->where('gender', 'putri')->count();
        $verifiedTeams = Team::where('event_id', $activeEvent->id)
            ->whereIn('registration_status', ['tahap_1_sah', 'tahap_2_sah'])
            ->count();

        $nowWib = now('Asia/Jakarta');
        $startAt = $activeEvent->start_date?->copy()->timezone('Asia/Jakarta');
        $endAt = $activeEvent->end_date?->copy()->timezone('Asia/Jakarta');
        $eventYear = $startAt ? $startAt->format('Y') : $nowWib->format('Y');
        $countdownLabel = $startAt
            ? $startAt->translatedFormat('j F Y').' · '.$startAt->format('H.i').' WIB'
            : '4 April '.$eventYear.' · 08.00 WIB';

        $compEndAt = $startAt
            ? (($endAt && $startAt->diffInDays($endAt) >= 4) ? $startAt->copy()->addDays(3) : ($endAt ?? $startAt->copy()->addDays(3)))
            : null;

        $eventDateRange = ($startAt && $compEndAt)
            ? ($startAt->month === $compEndAt->month && $startAt->year === $compEndAt->year
                ? $startAt->day.'–'.$compEndAt->day.' '.$startAt->translatedFormat('F Y')
                : $startAt->translatedFormat('d M').' – '.$compEndAt->translatedFormat('d M Y'))
            : '4–7 April '.$eventYear;

        $shortMonthMap = [
            1 => 'JAN', 2 => 'FEB', 3 => 'MAR', 4 => 'APR',
            5 => 'MEI', 6 => 'JUN', 7 => 'JUL', 8 => 'AGU',
            9 => 'SEP', 10 => 'OKT', 11 => 'NOV', 12 => 'DES',
        ];
        $fullMonthUpperMap = [
            1 => 'JANUARI', 2 => 'FEBRUARI', 3 => 'MARET', 4 => 'APRIL',
            5 => 'MEI', 6 => 'JUNI', 7 => 'JULI', 8 => 'AGUSTUS',
            9 => 'SEPTEMBER', 10 => 'OKTOBER', 11 => 'NOVEMBER', 12 => 'DESEMBER',
        ];

        $dayRange = ($startAt && $compEndAt)
            ? ($startAt->day === $compEndAt->day
                ? (string) $startAt->day
                : $startAt->day.'–'.$compEndAt->day)
            : '4–7';

        $monthYearUpper = $startAt
            ? (($fullMonthUpperMap[$startAt->month] ?? strtoupper($startAt->format('F'))).' '.$eventYear)
            : 'APRIL '.$eventYear;

        $locationParts = array_map('trim', explode(',', (string) $activeEvent->location));
        $locationCity = $locationParts[1] ?? ($locationParts[0] ?? 'Aceh');
        $shortDateTag = $startAt
            ? $dayRange.' '.($shortMonthMap[$startAt->month] ?? strtoupper($startAt->format('M'))).' '.$eventYear.' · '.strtoupper($locationCity)
            : '4–7 APR '.$eventYear.' · PIDIE';

        $initialScheduleDay = 0;
        if ($startAt && $compEndAt) {
            $todayWib = $nowWib->copy()->startOfDay();
            $hMinusOne = $startAt->copy()->startOfDay()->subDay();
            $compEndDay = $compEndAt->copy()->startOfDay();

            if ($todayWib->between($hMinusOne, $compEndDay)) {
                $initialScheduleDay = max(0, min(4, (int) $hMinusOne->diffInDays($todayWib)));
            } else {
                $firstDayWithItems = collect($scheduleDays)->first(fn (array $day): bool => ($day['total_count'] ?? 0) > 0);
                $initialScheduleDay = (int) ($firstDayWithItems['day_number'] ?? 0);
            }
        }

        $timeline = $this->susunTimeline($activeEvent);
        $shortName = $activeEvent->short_name ?: 'LT4';
        $displayTitle = 'LT-IV Aceh '.$eventYear;

        $eventMeta = [
            'short_name' => $shortName,
            'display_title' => $displayTitle,
            'upper_title' => strtoupper($displayTitle),
            'year' => $eventYear,
            'date_range' => $eventDateRange,
            'short_date_tag' => $shortDateTag,
            'month_year_upper' => $monthYearUpper,
            'day_range' => $dayRange,
            'location' => (string) $activeEvent->location,
            'location_city_upper' => strtoupper($locationCity),
            'hashtag' => '#'.strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $shortName)).'ACEH'.$eventYear,
        ];

        return view('publik.beranda', [
            'activeEvent' => $activeEvent,
            'allEvents' => $allEvents,
            'scheduleDays' => $scheduleDays,
            'scheduleSpan' => $scheduleSpan,
            'totalAgendaItems' => $totalAgendaItems,
            'initialScheduleDay' => $initialScheduleDay,
            'scheduleNotice' => $scheduleNotice,
            'newsPosts' => $newsPosts,
            'newsNotice' => $newsNotice,
            'timelineSteps' => $timeline['steps'],
            'timelineProgressPercent' => $timeline['progress_percent'],
            'eventMeta' => $eventMeta,
            'countdownLabel' => $countdownLabel,
            'eventDateRange' => $eventDateRange,
            'stats' => [
                'kwarcabs_count' => $kwarcabsCount,
                'kota_count' => $kotaCount,
                'kabupaten_count' => $kabupatenCount,
                'teams_count' => $totalTeams,
                'teams_putra_count' => $putraTeamsCount,
                'teams_putri_count' => $putriTeamsCount,
                'verified_teams_count' => $verifiedTeams,
                'competitions_count' => $allScoreboard->count(),
                'completed_competitions_count' => $allScoreboard->where('status', 'selesai')->count(),
            ],
        ]);
    }

    /**
     * Susun 5 tahapan ringkas timeline LT-IV Aceh berbasis tanggal event aktif & waktu server (WIB).
     *
     * @return array{steps: array<int, array{num: string, period: string, status: string, tone: string, title: string}>, progress_percent: int}
     */
    private function susunTimeline(Event $activeEvent): array
    {
        $nowWib = now('Asia/Jakarta');
        $startAt = $activeEvent->start_date?->copy()->timezone('Asia/Jakarta') ?? Carbon::create(2027, 4, 4, 8, 0, 0, 'Asia/Jakarta');
        $year = (int) $startAt->year;
        $hMinusOne = $startAt->copy()->subDay();

        $shortMonths = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $formatDayMonth = fn (Carbon $dt): string => $dt->day.' '.($shortMonths[$dt->month] ?? $dt->format('M'));

        $regStart = Carbon::create($year, 1, 1, 0, 0, 0, 'Asia/Jakarta');
        $regEnd = Carbon::create($year, 1, 24, 23, 59, 59, 'Asia/Jakarta');
        $regOpenActual = $activeEvent->registration_open_at?->copy()->timezone('Asia/Jakarta');
        $regCloseActual = $activeEvent->registration_close_at?->copy()->timezone('Asia/Jakarta');

        $isRegActive = ($regOpenActual && $regCloseActual && $nowWib->between($regOpenActual, $regCloseActual))
            || $nowWib->between($regStart, $regEnd);

        $rawSteps = [
            [
                'num' => '01',
                'period' => '01 Jan – 24 Jan',
                'title' => 'Pendaftaran',
                'start' => $regStart,
                'end' => $regEnd,
                'force_active' => $isRegActive && $nowWib->lt($regEnd),
                'is_peak' => false,
            ],
            [
                'num' => '02',
                'period' => '01 Feb – 4 Feb',
                'title' => 'Seleksi Berkas',
                'start' => Carbon::create($year, 2, 1, 0, 0, 0, 'Asia/Jakarta'),
                'end' => Carbon::create($year, 2, 4, 23, 59, 59, 'Asia/Jakarta'),
                'force_active' => false,
                'is_peak' => false,
            ],
            [
                'num' => '03',
                'period' => '12 Feb – 18 Feb',
                'title' => 'Pemberian Nomor Kapling',
                'start' => Carbon::create($year, 2, 12, 0, 0, 0, 'Asia/Jakarta'),
                'end' => Carbon::create($year, 2, 18, 23, 59, 59, 'Asia/Jakarta'),
                'force_active' => false,
                'is_peak' => false,
            ],
            [
                'num' => '04',
                'period' => $formatDayMonth($hMinusOne),
                'title' => 'Verifikasi Lapangan',
                'start' => $hMinusOne->copy()->startOfDay(),
                'end' => $hMinusOne->copy()->endOfDay(),
                'force_active' => false,
                'is_peak' => false,
            ],
            [
                'num' => '05',
                'period' => $formatDayMonth($startAt),
                'title' => 'Mulai Acara',
                'start' => $startAt->copy()->startOfDay(),
                'end' => $activeEvent->end_date?->copy()->timezone('Asia/Jakarta')->endOfDay() ?? $startAt->copy()->addDays(3)->endOfDay(),
                'force_active' => false,
                'is_peak' => true,
            ],
        ];

        $steps = [];
        $activeOrLastDoneIndex = 0;

        foreach ($rawSteps as $idx => $raw) {
            if ($raw['is_peak']) {
                $tone = $nowWib->gt($raw['end']) ? 'done' : 'peak';
                $status = $nowWib->gt($raw['end']) ? 'Selesai' : ($nowWib->between($raw['start'], $raw['end']) ? 'Berjalan' : 'Hari H');
            } elseif ($raw['force_active'] || $nowWib->between($raw['start'], $raw['end'])) {
                $tone = 'active';
                $status = 'Berjalan';
            } elseif ($nowWib->gt($raw['end'])) {
                $tone = 'done';
                $status = 'Selesai';
            } else {
                $tone = 'normal';
                $status = 'Terjadwal';
            }

            if (in_array($tone, ['done', 'active'], true) || ($raw['is_peak'] && $status === 'Berjalan')) {
                $activeOrLastDoneIndex = $idx;
            }

            $steps[] = [
                'num' => $raw['num'],
                'period' => $raw['period'],
                'status' => $status,
                'tone' => $tone,
                'title' => $raw['title'],
            ];
        }

        $progressPercent = match ($activeOrLastDoneIndex) {
            0 => 0,
            1 => 25,
            2 => 50,
            3 => 75,
            default => 100,
        };

        if ($steps[0]['tone'] === 'active') {
            $progressPercent = 12;
        } elseif ($steps[0]['tone'] === 'done' && $steps[1]['tone'] === 'normal') {
            $progressPercent = 18;
        }

        return [
            'steps' => $steps,
            'progress_percent' => $progressPercent,
        ];
    }
}
