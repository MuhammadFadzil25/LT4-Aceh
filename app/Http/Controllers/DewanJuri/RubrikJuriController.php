<?php

namespace App\Http\Controllers\DewanJuri;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Services\Perlombaan\PenilaianJuriService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RubrikJuriController extends Controller
{
    public function __construct(
        private readonly PenilaianJuriService $penilaianJuriService,
    ) {}

    private function activeEvent(): Event
    {
        return Event::where('is_active', true)->first() ?? Event::firstOrFail();
    }

    public function index(Request $request)
    {
        return view('juri.rubrik', $this->penilaianJuriService->buildWorkspaceData(Auth::user(), $this->activeEvent(), $request->query('lomba'), $request->query('tab')));
    }
}
