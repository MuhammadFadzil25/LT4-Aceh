<?php

namespace App\Http\Controllers\Kwarcab;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\RegistrationTemplate;
use App\Services\Administrasi\PendaftaranReguService;
use App\Services\Administrasi\SyaratBerkasService;
use Illuminate\Support\Facades\Auth;

class TemplateKwarcabController extends Controller
{
    public function __construct(
        private readonly PendaftaranReguService $pendaftaranReguService,
    ) {}

    private function activeEvent(): Event
    {
        return Event::where('is_active', true)->first() ?? Event::firstOrFail();
    }

    public function index()
    {
        $ctx = $this->pendaftaranReguService->muatKonteksKwarcab(Auth::user(), $this->activeEvent());
        $event = $ctx['event'];

        $templates = RegistrationTemplate::where('event_id', $event->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('kwarcab.template', [
            'user' => $ctx['user'],
            'activeEvent' => $event,
            'kwarcab' => $ctx['kwarcab'],
            'cleanName' => $ctx['cleanName'],
            'kwarcabTitle' => $ctx['kwarcabTitle'],
            'window' => $ctx['window'],
            'templates' => $templates,
            'docRequirements' => [
                'kontingen' => SyaratBerkasService::KONTINGEN_DOCS,
                'regu' => SyaratBerkasService::REGU_DOCS,
                'bindamping' => SyaratBerkasService::BINDAMPING_DOCS,
                'pinkoncab' => SyaratBerkasService::PINKONCAB_DOCS,
                'peserta' => SyaratBerkasService::PARTICIPANT_DOCS,
            ],
            'minAge' => $event->min_age_years ?? 11,
            'maxAge' => $event->max_age_years ?? 15,
        ]);
    }
}
