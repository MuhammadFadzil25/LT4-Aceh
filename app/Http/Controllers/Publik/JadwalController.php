<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventSchedule;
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
        $totalAgendaItems = collect($scheduleDays)->sum('total_count');

        return view('publik.jadwal', [
            'activeEvent' => $activeEvent,
            'scoreboardData' => $scoreboardData,
            'scheduleDays' => $scheduleDays,
            'scheduleSpan' => $scheduleSpan,
            'categories' => $categories,
            'initialDay' => $initialDay,
            'totalAgendaItems' => $totalAgendaItems,
            'publicNotice' => $activeEvent->publicNoticeFor('jadwal', $totalAgendaItems === 0),
        ]);
    }
}
