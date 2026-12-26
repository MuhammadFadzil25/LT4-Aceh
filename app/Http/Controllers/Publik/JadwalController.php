<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventSchedule;
use App\Models\Kwarcab;
use App\Services\Perlombaan\JadwalLombaService;
use App\Services\Perlombaan\PapanSkorService;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function __construct(
        private readonly PapanSkorService $papanSkorService,
        private readonly JadwalLombaService $jadwalLombaService,
    ) {}

    public function index(Request $request)
    {
        $activeEvent = Event::where('is_active', true)->first() ?? Event::firstOrFail();
        $scoreboardData = $this->papanSkorService->buildForEvent($activeEvent);
        $generalSchedules = EventSchedule::where('event_id', $activeEvent->id)
            ->orderBy('day_number')
            ->orderBy('start_at')
            ->orderBy('sort_order')
            ->get();

        $scheduleDays = $this->jadwalLombaService->susunAgendaEmpatHari($activeEvent, $scoreboardData, $generalSchedules);
        $scheduleSpan = $this->jadwalLombaService->rentangTanggal($scheduleDays);
        $categories = collect($generalSchedules)->pluck('category')
            ->concat(collect($scoreboardData)->pluck('category'))
            ->unique()
            ->values()
            ->all();
        $initialDay = max(0, min(4, (int) $request->query('hari', 0)));
        $totalAgendaItems = (int) collect($scheduleDays)->sum('total_count');
        $competitionsCount = count($scoreboardData);
        $generalCount = $generalSchedules->count();
        $kwarcabsCount = Kwarcab::count();

        $startAt = $activeEvent->start_date?->copy()->timezone('Asia/Jakarta');
        $endAt = $activeEvent->end_date?->copy()->timezone('Asia/Jakarta');
        $eventYear = $startAt ? $startAt->format('Y') : now('Asia/Jakarta')->format('Y');

        $compEndAt = $startAt
            ? (($endAt && $startAt->diffInDays($endAt) >= 4) ? $startAt->copy()->addDays(3) : ($endAt ?? $startAt->copy()->addDays(3)))
            : null;

        $eventDateRange = ($startAt && $compEndAt)
            ? ($startAt->month === $compEndAt->month && $startAt->year === $compEndAt->year
                ? $startAt->day.'–'.$compEndAt->day.' '.$startAt->translatedFormat('F Y')
                : $startAt->translatedFormat('d M').' – '.$compEndAt->translatedFormat('d M Y'))
            : '4–7 April '.$eventYear;

        return view('publik.jadwal', [
            'activeEvent' => $activeEvent,
            'scoreboardData' => $scoreboardData,
            'scheduleDays' => $scheduleDays,
            'scheduleSpan' => $scheduleSpan,
            'categories' => $categories,
            'initialDay' => $initialDay,
            'totalAgendaItems' => $totalAgendaItems,
            'competitionsCount' => $competitionsCount,
            'generalCount' => $generalCount,
            'eventYear' => $eventYear,
            'eventDateRange' => $eventDateRange,
            'stats' => [
                'kwarcabs_count' => $kwarcabsCount,
                'competitions_count' => $competitionsCount,
            ],
            'publicNotice' => $activeEvent->publicNoticeFor('jadwal', $totalAgendaItems === 0),
        ]);
    }
}
