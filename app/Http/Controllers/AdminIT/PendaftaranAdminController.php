<?php

namespace App\Http\Controllers\AdminIT;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Event;
use App\Models\Kwarcab;
use App\Models\Participant;
use App\Models\RegistrationTemplate;
use App\Models\Team;
use App\Models\TeamAdvisor;
use App\Services\Administrasi\JadwalPendaftaranService;
use App\Services\AdminIT\PusatKendaliService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PendaftaranAdminController extends Controller
{
    public function __construct(
        private readonly PusatKendaliService $pusatKendaliService,
        private readonly JadwalPendaftaranService $jadwalPendaftaranService,
    ) {}

    private function activeEvent(): Event
    {
        return Event::where('is_active', true)->first() ?? Event::firstOrFail();
    }

    public function index()
    {
        $event = $this->activeEvent();

        $lockedDocs = Document::with(['verifier', 'stage2Verifier', 'documentable'])
            ->where(function ($q) {
                $q->where('stage1_status', 'valid')->orWhere('stage2_status', 'sesuai_fisik');
            })
            ->latest('verified_at')
            ->limit(60)
            ->get()
            ->map(function (Document $d) {
                $owner = $d->documentable;
                $ownerLabel = match (true) {
                    $owner instanceof Participant => $owner->full_name.' ('.($owner->team?->kwarcab?->displayTitle() ?? '-').')',
                    $owner instanceof TeamAdvisor => 'Bindamping: '.$owner->full_name,
                    $owner instanceof Team => 'Regu '.$owner->name,
                    $owner instanceof Kwarcab => $owner->displayTitle(),
                    default => 'Berkas',
                };

                return [
                    'id' => $d->id,
                    'doc_label' => $d->doc_label,
                    'owner_label' => $ownerLabel,
                    'verifier_name' => $d->verifier?->name,
                    'stage2_verifier_name' => $d->stage2Verifier?->name,
                ];
            })->values()->all();

        return view('admin-it.pendaftaran', [
            'activeEvent' => $event,
            'lockedDocs' => $lockedDocs,
            'templates' => RegistrationTemplate::where('event_id', $event->id)->orderBy('sort_order')->get(),
        ]);
    }

    public function resetVerifikasiDokumen(Request $request, Document $document)
    {
        $validated = $request->validate([
            'note' => ['required', 'string', 'min:5', 'max:300'],
        ]);

        $this->pusatKendaliService->resetVerifikasiDokumen($document, $validated['note'], Auth::user());

        return redirect()->route('admin.pendaftaran.index')
            ->with('success', 'Kunci validasi dokumen "'.$document->doc_label.'" berhasil dibuka oleh Admin IT.');
    }

    public function perbaruiJadwalPendaftaran(Request $request)
    {
        $validated = $request->validate([
            'registration_open_at' => ['required', 'date'],
            'registration_close_at' => ['required', 'date', 'after:registration_open_at'],
            'min_age_years' => ['required', 'integer', 'min:9', 'max:14'],
            'max_age_years' => ['required', 'integer', 'min:12', 'max:17', 'gte:min_age_years'],
        ]);

        $this->jadwalPendaftaranService->perbaruiJadwal($this->activeEvent(), $validated, Auth::user());

        return redirect()->route('admin.pendaftaran.index')
            ->with('success', 'Jadwal pendaftaran berhasil diperbarui oleh Admin IT.');
    }

    public function simpanTemplate(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', Rule::in(['juknis', 'kontingen', 'regu', 'bindamping', 'pinkoncab', 'peserta'])],
            'description' => ['nullable', 'string', 'max:400'],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
        ]);

        $tpl = $this->jadwalPendaftaranService->simpanTemplate($this->activeEvent(), $validated, $validated['file'], true, Auth::user());

        return redirect()->route('admin.pendaftaran.index')
            ->with('success', 'Template "'.$tpl->title.'" berhasil ditambahkan.');
    }

    public function perbaruiTemplate(Request $request, RegistrationTemplate $template)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', Rule::in(['juknis', 'kontingen', 'regu', 'bindamping', 'pinkoncab', 'peserta'])],
            'description' => ['nullable', 'string', 'max:400'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
        ]);

        $tpl = $this->jadwalPendaftaranService->perbaruiTemplate($template, $validated, $request->file('file'), Auth::user());

        return redirect()->route('admin.pendaftaran.index')
            ->with('success', 'Template "'.$tpl->title.'" berhasil diperbarui.');
    }

    public function hapusTemplate(RegistrationTemplate $template)
    {
        $title = $this->jadwalPendaftaranService->hapusTemplate($template, Auth::user());

        return redirect()->route('admin.pendaftaran.index')
            ->with('success', 'Template "'.$title.'" dipindahkan ke Arsip / Sampah.');
    }
}
