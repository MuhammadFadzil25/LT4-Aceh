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

class DataKwarcabController extends Controller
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

    public function index()
    {
        $ctx = $this->pendaftaranReguService->muatKonteksKwarcab(Auth::user(), $this->activeEvent());
        $event = $ctx['event'];
        $kwarcab = $ctx['kwarcab'];
        $editable = $ctx['teams']->isEmpty()
            ? $ctx['window']['open']
            : $ctx['teams']->every(fn (Team $item) => $this->jadwalPendaftaranService->canKwarcabEditTeam($item, $event));

        $formFields = $this->formPendaftaranService->fieldsForScope('kwarcab');
        $docMeta = $this->formPendaftaranService->activeDocMetaForScope('kwarcab');
        $activeDocKeys = array_keys($docMeta);
        $kontingenDocs = collect($ctx['kontingenDocs'])
            ->filter(fn ($d) => in_array($d['doc_type'], $activeDocKeys, true) || ! empty($d['file_path']))
            ->values()
            ->all();

        $docsTotal = count($docMeta);
        $docsUploaded = collect($kontingenDocs)->filter(fn ($d) => ! empty($d['file_path']))->count();
        $docsValid = collect($kontingenDocs)->where('status', 'valid')->count();

        $requiredBioKeys = collect($formFields)
            ->filter(fn ($f) => ! empty($f['is_visible']) && ! empty($f['is_required']))
            ->keys()
            ->all();
        $bioComplete = collect($requiredBioKeys)->every(fn (string $key) => filled($kwarcab->{$key} ?? null));
        $districts = config('aceh_kecamatan.'.$kwarcab->code, []);

        return view('kwarcab.data-kwarcab', [
            'user' => $ctx['user'],
            'activeEvent' => $event,
            'kwarcab' => $kwarcab,
            'cleanName' => $ctx['cleanName'],
            'kwarcabTitle' => $ctx['kwarcabTitle'],
            'window' => $ctx['window'],
            'editable' => $editable,
            'formFields' => $formFields,
            'docMeta' => $docMeta,
            'kontingenDocs' => $kontingenDocs,
            'docsTotal' => $docsTotal,
            'docsUploaded' => $docsUploaded,
            'docsValid' => $docsValid,
            'bioComplete' => $bioComplete,
            'districts' => $districts,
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

        $formFields = $this->formPendaftaranService->fieldsForScope('kwarcab');
        $ruleFor = fn (string $key, array $extra): array => array_merge(
            [(! empty($formFields[$key]['is_visible']) && ! empty($formFields[$key]['is_required'])) ? 'required' : 'nullable'],
            $extra
        );

        $validated = $request->validate([
            'chairperson_name' => $ruleFor('chairperson_name', ['string', 'max:120']),
            'chairperson_id_number' => $ruleFor('chairperson_id_number', ['string', 'max:60']),
            'secretary_name' => $ruleFor('secretary_name', ['string', 'max:120']),
            'secretary_id_number' => $ruleFor('secretary_id_number', ['string', 'max:60']),
            'contact_person' => $ruleFor('contact_person', ['string', 'max:120']),
            'contact_phone' => $ruleFor('contact_phone', ['string', 'max:30']),
            'office_email' => $ruleFor('office_email', ['email', 'max:150']),
            'district' => $ruleFor('district', ['string', 'max:120']),
            'secretariat_address' => $ruleFor('secretariat_address', ['string', 'max:500']),
        ], [
            'chairperson_name.required' => ($formFields['chairperson_name']['label'] ?? 'Nama Ketua Kwarcab').' wajib diisi.',
            'secretary_name.required' => ($formFields['secretary_name']['label'] ?? 'Nama Sekretaris Kwarcab').' wajib diisi.',
            'contact_person.required' => ($formFields['contact_person']['label'] ?? 'Penanggung jawab kontingen').' wajib diisi.',
            'contact_phone.required' => ($formFields['contact_phone']['label'] ?? 'No. HP penanggung jawab kontingen').' wajib diisi.',
        ]);

        $validated['province'] = 'Aceh';

        $this->pendaftaranReguService->simpanDataKwarcab($kwarcab, $validated, Auth::user());

        return redirect()
            ->route('kwarcab.data.index')
            ->with('success', 'Data identitas Kwarcab berhasil disimpan.');
    }
}
