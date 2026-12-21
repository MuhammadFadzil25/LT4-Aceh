<?php

namespace App\Http\Controllers\Kwarcab;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Team;
use App\Services\Administrasi\IdentitasKontingenService;
use App\Services\Administrasi\JadwalPendaftaranService;
use App\Services\Administrasi\PendaftaranReguService;
use App\Services\Administrasi\SyaratBerkasService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DataKwarcabController extends Controller
{
    public function __construct(
        private readonly IdentitasKontingenService $identitasKontingenService,
        private readonly JadwalPendaftaranService $jadwalPendaftaranService,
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
        $kwarcab = $ctx['kwarcab'];
        $editable = $ctx['teams']->isEmpty()
            ? $ctx['window']['open']
            : $ctx['teams']->every(fn (Team $item) => $this->jadwalPendaftaranService->canKwarcabEditTeam($item, $event));

        $docsTotal = count(SyaratBerkasService::KONTINGEN_DOCS);
        $docsUploaded = collect($ctx['kontingenDocs'])->filter(fn ($d) => ! empty($d['file_path']))->count();
        $bioComplete = filled($kwarcab->name) && filled($kwarcab->contact_person) && filled($kwarcab->contact_phone);

        return view('kwarcab.data-kwarcab', [
            'user' => $ctx['user'],
            'activeEvent' => $event,
            'kwarcab' => $kwarcab,
            'cleanName' => $ctx['cleanName'],
            'kwarcabTitle' => $ctx['kwarcabTitle'],
            'window' => $ctx['window'],
            'editable' => $editable,
            'kontingenDocs' => $ctx['kontingenDocs'],
            'docsTotal' => $docsTotal,
            'docsUploaded' => $docsUploaded,
            'bioComplete' => $bioComplete,
            'isComplete' => $bioComplete && $docsUploaded >= $docsTotal,
        ]);
    }

    public function simpan(Request $request)
    {
        $event = $this->activeEvent();
        $kwarcab = $this->identitasKontingenService->resolveKwarcabForUser(Auth::user());
        $teams = $kwarcab->teams()->where('event_id', $event->id)->get();

        if ($teams->isNotEmpty() && $teams->contains(fn (Team $item) => ! $this->jadwalPendaftaranService->canKwarcabEditTeam($item, $event))) {
            return back()->with('error', 'Data Kwarcab tidak dapat diubah selama ada regu yang sudah disubmit atau dikunci.');
        }

        $validated = $request->validate([
            'chairperson_name' => ['nullable', 'string', 'max:120'],
            'secretary_name' => ['nullable', 'string', 'max:120'],
            'contact_person' => ['required', 'string', 'max:120'],
            'contact_phone' => ['required', 'string', 'max:30'],
            'office_email' => ['nullable', 'email', 'max:150'],
            'secretariat_address' => ['nullable', 'string', 'max:500'],
        ]);

        $this->pendaftaranReguService->simpanDataKwarcab($kwarcab, $validated, Auth::user());

        return redirect()
            ->route('kwarcab.data.index')
            ->with('success', 'Data identitas dan kontak Kwarcab berhasil disimpan.');
    }
}
