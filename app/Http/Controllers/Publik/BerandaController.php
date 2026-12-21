<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Kwarcab;
use App\Models\NewsPost;
use App\Models\Team;
use App\Services\Perlombaan\JadwalLombaService;
use App\Services\Perlombaan\PapanSkorService;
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
        $scheduleDays = $this->jadwalLombaService->susunAgendaEmpatHari($activeEvent, $allScoreboard->all());
        $scheduleSpan = $this->jadwalLombaService->rentangTanggal($scheduleDays);

        $newsPosts = NewsPost::with('competition')
            ->where('event_id', $activeEvent->id)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $kwarcabsCount = Kwarcab::count();
        $kotaCount = Kwarcab::where('region_type', 'kota')->count();
        $kabupatenCount = Kwarcab::where('region_type', 'kabupaten')->count();
        $totalTeams = Team::where('event_id', $activeEvent->id)->count();
        $putraTeamsCount = Team::where('event_id', $activeEvent->id)->where('gender', 'putra')->count();
        $putriTeamsCount = Team::where('event_id', $activeEvent->id)->where('gender', 'putri')->count();
        $verifiedTeams = Team::where('event_id', $activeEvent->id)
            ->whereIn('registration_status', ['tahap_1_sah', 'tahap_2_sah'])
            ->count();

        $startAt = $activeEvent->start_date?->copy()->timezone('Asia/Jakarta');
        $endAt = $activeEvent->end_date?->copy()->timezone('Asia/Jakarta');
        $countdownLabel = $startAt ? $startAt->translatedFormat('j F Y').' · '.$startAt->format('H.i').' WIB' : '4 April 2027 · 08.00 WIB';
        $eventDateRange = ($startAt && $endAt)
            ? ($startAt->month === $endAt->month && $startAt->year === $endAt->year
                ? $startAt->day.'–'.$endAt->day.' '.$endAt->translatedFormat('F Y')
                : $startAt->translatedFormat('d M').' – '.$endAt->translatedFormat('d M Y'))
            : '4–8 April 2027';

        return view('publik.beranda', [
            'activeEvent' => $activeEvent,
            'allEvents' => $allEvents,
            'scheduleDays' => $scheduleDays,
            'scheduleSpan' => $scheduleSpan,
            'newsPosts' => $newsPosts,
            'flyerPath' => $activeEvent->flyer_path ?: 'images/flyer/flyer-lt4-aceh.jpg',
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
}
