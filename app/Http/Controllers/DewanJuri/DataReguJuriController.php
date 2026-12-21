<?php

namespace App\Http\Controllers\DewanJuri;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Services\Perlombaan\PenilaianJuriService;

class DataReguJuriController extends Controller
{
    public function __construct(
        private readonly PenilaianJuriService $penilaianJuriService,
    ) {}

    private function activeEvent(): Event
    {
        return Event::where('is_active', true)->first() ?? Event::firstOrFail();
    }

    public function index()
    {
        return view('juri.regu', $this->penilaianJuriService->buildDataReguForJuri($this->activeEvent()));
    }
}
