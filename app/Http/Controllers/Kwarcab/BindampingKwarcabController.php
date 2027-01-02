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

class BindampingKwarcabController extends Controller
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
        $putraData = $this->pendaftaranReguService->formatTeamData($ctx['teams']->get('putra'), $event, $ctx['kontingenDocs']);
        $putriData = $this->pendaftaranReguService->formatTeamData($ctx['teams']->get('putri'), $event, $ctx['kontingenDocs']);
        $initialTab = $request->query('tab') === 'putri' ? 'putri' : 'putra';

        $formFields = $this->formPendaftaranService->fieldsForScope('bindamping');
        $docMeta = $this->formPendaftaranService->activeDocMetaForScope('bindamping');

        return view('kwarcab.bindamping', [
            'user' => $ctx['user'],
            'activeEvent' => $event,
            'kwarcab' => $ctx['kwarcab'],
            'cleanName' => $ctx['cleanName'],
            'kwarcabTitle' => $ctx['kwarcabTitle'],
            'window' => $ctx['window'],
            'putraData' => $putraData,
            'putriData' => $putriData,
            'formFields' => $formFields,
            'docMeta' => $docMeta,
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

        $formFields = $this->formPendaftaranService->fieldsForScope('bindamping');
        $ruleFor = fn (string $key, array $extra): array => array_merge(
            [(! empty($formFields[$key]['is_visible']) && ! empty($formFields[$key]['is_required'])) ? 'required' : 'nullable'],
            $extra
        );

        $validated = $request->validate([
            'full_name' => $ruleFor('full_name', ['string', 'max:120']),
            'nta_number' => $ruleFor('nta_number', ['string', 'max:40']),
            'phone' => $ruleFor('phone', ['string', 'max:30']),
            'bpjs_number' => $ruleFor('bpjs_number', ['digits:13']),
            'photo' => $ruleFor('photo', ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048']),
        ]);

        $this->pendaftaranReguService->simpanBindamping($team, $kwarcab, $validated, $request->file('photo'), Auth::user());

        return redirect()
            ->route('kwarcab.bindamping.index', ['tab' => $team->gender])
            ->with('success', 'Data Pembina Pendamping '.($team->gender === 'putra' ? 'Putra' : 'Putri').' berhasil disimpan.');
    }
}
