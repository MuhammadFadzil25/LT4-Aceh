<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Services\Administrasi\RekapAdministrasiService;
use Illuminate\Support\Facades\Auth;

class AdministrasiPanitiaController extends Controller
{
    public function __construct(
        private readonly RekapAdministrasiService $rekapAdministrasiService,
    ) {}

    private function activeEvent(): Event
    {
        return Event::where('is_active', true)->first() ?? Event::firstOrFail();
    }

    public function index()
    {
        $event = $this->activeEvent();
        $rekap = $this->rekapAdministrasiService->ringkasanKwarda($event);

        return view('panitia.administrasi', [
            'user' => Auth::user(),
            'activeEvent' => $event,
            'kwarcabRows' => $rekap['kwarcabRows'],
            'summary' => $rekap['summary'],
        ]);
    }

    public function eksporCsv()
    {
        return $this->rekapAdministrasiService->eksporCsv($this->activeEvent());
    }
}
