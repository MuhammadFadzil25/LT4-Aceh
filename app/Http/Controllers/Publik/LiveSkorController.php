<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Services\Perlombaan\JadwalLombaService;
use App\Services\Perlombaan\PapanSkorService;
use Illuminate\Http\Request;

class LiveSkorController extends Controller
{
    public function __construct(
        private readonly PapanSkorService $papanSkorService,
        private readonly JadwalLombaService $jadwalLombaService,
    ) {}

    private function activeEvent(): Event
    {
        return Event::where('is_active', true)->first() ?? Event::firstOrFail();
    }

    private function renderLiveSkorPage(string $initialMode = 'skor')
    {
        $activeEvent = $this->activeEvent();
        $scoreboardData = $this->papanSkorService->buildForEvent($activeEvent);
        $rawDays = $this->jadwalLombaService->susunAgendaEmpatHari($activeEvent, $scoreboardData);
        $scheduleDays = collect($rawDays)
            ->filter(fn ($d) => (int) ($d['day_number'] ?? 0) >= 1)
            ->values()
            ->all();
        $scheduleSpan = $this->jadwalLombaService->rentangTanggal($scheduleDays);
        $overall = $this->papanSkorService->buildOverallStandings($activeEvent, true);
        $eventYear = $activeEvent->start_date?->copy()->timezone('Asia/Jakarta')->format('Y') ?? now('Asia/Jakarta')->format('Y');

        return view('publik.live-skor', [
            'activeEvent' => $activeEvent,
            'eventYear' => $eventYear,
            'tvCompetitions' => $scoreboardData,
            'scheduleDays' => $scheduleDays,
            'scheduleSpan' => $scheduleSpan,
            'overall' => $overall,
            'rankingRules' => PapanSkorService::RANKING_RULES,
            'scoreVersion' => $this->papanSkorService->scoreboardVersion($activeEvent),
            'initialMode' => $initialMode,
            'updatedAt' => now('Asia/Jakarta')->format('H:i:s').' WIB',
            'publicNotice' => $activeEvent->publicNoticeFor('perlombaan', empty($scoreboardData)),
        ]);
    }

    public function index()
    {
        return $this->renderLiveSkorPage('skor');
    }

    public function feed(Request $request)
    {
        $activeEvent = $this->activeEvent();
        $version = $this->papanSkorService->scoreboardVersion($activeEvent);
        $since = (string) $request->query('since', '');
        $headers = [
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
        ];

        if ($since !== '' && hash_equals($version, $since)) {
            return response()->json([
                'changed' => false,
                'version' => $version,
                'updated_at' => now('Asia/Jakarta')->format('H:i:s').' WIB',
            ], 200, $headers);
        }

        return response()->json([
            'changed' => true,
            'version' => $version,
            'updated_at' => now('Asia/Jakarta')->format('H:i:s').' WIB',
            'competitions' => $this->papanSkorService->buildForEvent($activeEvent),
            'overall' => $this->papanSkorService->buildOverallStandings($activeEvent, true),
        ], 200, $headers);
    }

    public function klasemen()
    {
        return $this->renderLiveSkorPage('klasemen');
    }
}
