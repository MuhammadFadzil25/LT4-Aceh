<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\Event;
use App\Services\Perlombaan\PapanSkorService;

class ManajemenJuriPanitiaController extends Controller
{
    public function __construct(private readonly PapanSkorService $papanSkorService) {}

    public function index()
    {
        $event = Event::where('is_active', true)->first() ?? Event::firstOrFail();
        $judgeUsers = $this->papanSkorService->daftarJuri();

        $competitions = Competition::with(['judgeAssignments.user'])
            ->where('event_id', $event->id)
            ->orderBy('day_number')
            ->orderBy('start_at')
            ->orderBy('code')
            ->get()
            ->map(function (Competition $c) {
                return [
                    'id' => $c->id,
                    'code' => $c->code,
                    'name' => $c->name,
                    'day_number' => $c->day_number,
                    'location_post' => $c->location_post,
                    'pic_name' => $c->pic_name,
                    'status' => $c->status,
                    'judges' => $c->judgeAssignments->map(fn ($ja) => [
                        'index' => $ja->judge_index,
                        'label' => $ja->initial_label,
                        'user_id' => $ja->user_id,
                        'user_name' => $ja->user?->name ?? '-',
                    ])->values()->all(),
                ];
            })->values()->all();

        $stats = [
            'total_judges' => count($judgeUsers),
            'active_judges' => collect($judgeUsers)->where('is_active', true)->count(),
            'assigned_judges' => collect($judgeUsers)->whereNotNull('assigned_competition_id')->count(),
            'standby_judges' => collect($judgeUsers)->whereNull('assigned_competition_id')->count(),
        ];

        return view('panitia.juri', [
            'activeEvent' => $event,
            'judgeUsers' => $judgeUsers,
            'competitions' => $competitions,
            'stats' => $stats,
        ]);
    }
}
