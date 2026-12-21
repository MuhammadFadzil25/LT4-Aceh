<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Kwarcab;
use App\Services\Perlombaan\PapanSkorService;

class PerlombaanController extends Controller
{
    public function __construct(private readonly PapanSkorService $papanSkorService) {}

    public function index()
    {
        $activeEvent = Event::where('is_active', true)->first() ?? Event::firstOrFail();
        $scoreboardData = $this->papanSkorService->buildForEvent($activeEvent);
        $kwarcabs = Kwarcab::orderBy('code')->get();

        return view('publik.perlombaan', [
            'activeEvent' => $activeEvent,
            'scoreboardData' => $scoreboardData,
            'kwarcabs' => $kwarcabs,
            'publicNotice' => $activeEvent->publicNoticeFor('perlombaan', empty($scoreboardData)),
        ]);
    }
}
