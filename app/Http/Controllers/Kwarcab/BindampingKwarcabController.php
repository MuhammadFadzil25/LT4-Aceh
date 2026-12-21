<?php

namespace App\Http\Controllers\Kwarcab;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Team;
use App\Services\Administrasi\IdentitasKontingenService;
use App\Services\Administrasi\JadwalPendaftaranService;
use App\Services\Administrasi\PendaftaranReguService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class BindampingKwarcabController extends Controller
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

    public function index(Request $request)
    {
        $ctx = $this->pendaftaranReguService->muatKonteksKwarcab(Auth::user(), $this->activeEvent());
        $event = $ctx['event'];
        $putraData = $this->pendaftaranReguService->formatTeamData($ctx['teams']->get('putra'), $event, $ctx['kontingenDocs']);
        $putriData = $this->pendaftaranReguService->formatTeamData($ctx['teams']->get('putri'), $event, $ctx['kontingenDocs']);
        $initialTab = $request->query('tab') === 'putri' ? 'putri' : 'putra';

        return view('kwarcab.bindamping', [
            'user' => $ctx['user'],
            'activeEvent' => $event,
            'kwarcab' => $ctx['kwarcab'],
            'cleanName' => $ctx['cleanName'],
            'kwarcabTitle' => $ctx['kwarcabTitle'],
            'window' => $ctx['window'],
            'putraData' => $putraData,
            'putriData' => $putriData,
            'initialTab' => $initialTab,
        ]);
    }

    public function simpan(Request $request, Team $team)
    {
        $event = $this->activeEvent();
        $kwarcab = $this->identitasKontingenService->resolveKwarcabForUser(Auth::user());

        if ($team->kwarcab_id !== $kwarcab->id) {
            abort(403);
        }

        if (! $this->jadwalPendaftaranService->canKwarcabEditTeam($team, $event)) {
            return back()->with('error', 'Data regu sudah dikunci. Data Pembina Pendamping tidak dapat diubah kecuali izin revisi dibuka Kwarda.');
        }

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'nta_number' => ['required', 'string', 'max:40'],
            'phone' => ['required', 'string', 'max:30'],
            'qualification' => ['required', Rule::in(['KMD', 'KML', 'KPD', 'KPL'])],
            'bpjs_number' => ['required', 'digits:13'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $this->pendaftaranReguService->simpanBindamping($team, $kwarcab, $validated, $request->file('photo'), Auth::user());

        return redirect()
            ->route('kwarcab.bindamping.index', ['tab' => $team->gender])
            ->with('success', 'Data Pembina Pendamping '.($team->gender === 'putra' ? 'Putra' : 'Putri').' berhasil disimpan.');
    }
}
