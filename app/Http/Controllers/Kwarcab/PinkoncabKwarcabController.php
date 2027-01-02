<?php

namespace App\Http\Controllers\Kwarcab;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Team;
use App\Services\Administrasi\FormPendaftaranService;
use App\Services\Administrasi\IdentitasKontingenService;
use App\Services\Administrasi\JadwalPendaftaranService;
use App\Services\Administrasi\PendaftaranReguService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PinkoncabKwarcabController extends Controller
{
    public function __construct(
        private readonly IdentitasKontingenService $identitasKontingenService,
        private readonly JadwalPendaftaranService $jadwalPendaftaranService,
        private readonly PendaftaranReguService $pendaftaranReguService,
        private readonly FormPendaftaranService $formPendaftaranService,
    ) {}

    private function activeEvent(): Event
    {
        return Event::where('is_active', true)->first() ?? Event::firstOrFail();
    }

    public function index(Request $request)
    {
        $ctx = $this->pendaftaranReguService->muatKonteksKwarcab(Auth::user(), $this->activeEvent());
        $event = $ctx['event'];
        $initialTab = $request->query('tab') === 'putri' ? 'putri' : 'putra';

        $putraTeam = $ctx['teams']->get('putra');
        $putriTeam = $ctx['teams']->get('putri');

        $putraEditable = $putraTeam
            ? $this->jadwalPendaftaranService->canKwarcabEditTeam($putraTeam, $event)
            : $ctx['window']['open'];
        $putriEditable = $putriTeam
            ? $this->jadwalPendaftaranService->canKwarcabEditTeam($putriTeam, $event)
            : $ctx['window']['open'];

        $formFields = $this->formPendaftaranService->fieldsForScope('pinkoncab');
        $docMeta = $this->formPendaftaranService->activeDocMetaForScope('pinkoncab');

        return view('kwarcab.pinkoncab', [
            'user' => $ctx['user'],
            'activeEvent' => $event,
            'kwarcab' => $ctx['kwarcab'],
            'cleanName' => $ctx['cleanName'],
            'kwarcabTitle' => $ctx['kwarcabTitle'],
            'window' => $ctx['window'],
            'pinkoncabData' => $ctx['pinkoncabData'],
            'putraEditable' => $putraEditable,
            'putriEditable' => $putriEditable,
            'formFields' => $formFields,
            'docMeta' => $docMeta,
            'initialTab' => $initialTab,
        ]);
    }

    public function simpan(Request $request, string $gender)
    {
        $event = $this->activeEvent();
        $kwarcab = $this->identitasKontingenService->resolveKwarcabForUser(Auth::user());
        $team = Team::where('event_id', $event->id)
            ->where('kwarcab_id', $kwarcab->id)
            ->where('gender', $gender)
            ->first();

        if ($team && ! $this->jadwalPendaftaranService->canKwarcabEditTeam($team, $event)) {
            return back()->with('error', 'Data regu '.ucfirst($gender).' sudah dikunci. Data Pinkoncab tidak dapat diubah kecuali izin revisi dibuka Kwarda.');
        }

        $formFields = $this->formPendaftaranService->fieldsForScope('pinkoncab');
        $ruleFor = fn (string $key, array $extra): array => array_merge(
            [(! empty($formFields[$key]['is_visible']) && ! empty($formFields[$key]['is_required'])) ? 'required' : 'nullable'],
            $extra
        );

        $validated = $request->validate([
            'full_name' => $ruleFor('full_name', ['string', 'max:120']),
            'nta_number' => $ruleFor('nta_number', ['string', 'max:60']),
            'phone' => $ruleFor('phone', ['string', 'max:30']),
            'bpjs_number' => $ruleFor('bpjs_number', ['digits:13']),
            'photo' => $ruleFor('photo', ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048']),
        ]);

        $this->pendaftaranReguService->simpanPinkoncab($kwarcab, $event, $gender, $validated, $request->file('photo'), Auth::user());

        return redirect()
            ->route('kwarcab.pinkoncab.index', ['tab' => $gender])
            ->with('success', 'Data Pimpinan Kontingen ('.($gender === 'putra' ? 'Putra' : 'Putri').') berhasil disimpan.');
    }
}
