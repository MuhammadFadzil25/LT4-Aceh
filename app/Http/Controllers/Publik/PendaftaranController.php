<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Kwarcab;
use App\Models\RegistrationTemplate;
use App\Models\Team;
use App\Services\Administrasi\JadwalPendaftaranService;

class PendaftaranController extends Controller
{
    public function __construct(private readonly JadwalPendaftaranService $jadwalPendaftaranService) {}

    public function index()
    {
        $activeEvent = Event::where('is_active', true)->first() ?? Event::firstOrFail();
        $kwarcabs = Kwarcab::with(['teams' => fn ($q) => $q->where('event_id', $activeEvent->id)])
            ->orderBy('code')
            ->get();

        $totalTeams = Team::where('event_id', $activeEvent->id)->count();
        $verifiedTeams = Team::where('event_id', $activeEvent->id)
            ->whereIn('registration_status', ['tahap_1_sah', 'tahap_2_sah'])
            ->count();

        $templates = RegistrationTemplate::where('event_id', $activeEvent->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $registrationWindow = $this->jadwalPendaftaranService->registrationWindowState($activeEvent);

        return view('publik.pendaftaran', [
            'activeEvent' => $activeEvent,
            'kwarcabs' => $kwarcabs,
            'templates' => $templates,
            'registrationWindow' => $registrationWindow,
            'stats' => [
                'kwarcabs_count' => $kwarcabs->count(),
                'teams_count' => $totalTeams,
                'verified_teams_count' => $verifiedTeams,
            ],
        ]);
    }
}
