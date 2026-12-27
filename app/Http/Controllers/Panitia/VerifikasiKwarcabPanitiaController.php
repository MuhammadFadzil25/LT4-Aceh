<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Event;
use App\Models\Kwarcab;
use App\Models\Participant;
use App\Models\Team;
use App\Services\Administrasi\RekapAdministrasiService;
use App\Services\Administrasi\SyaratBerkasService;
use App\Services\Administrasi\VerifikasiBerkasService;
use App\Services\Administrasi\VerifikasiLapanganService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class VerifikasiKwarcabPanitiaController extends Controller
{
    public function __construct(
        private readonly RekapAdministrasiService $rekapAdministrasiService,
        private readonly VerifikasiBerkasService $verifikasiBerkasService,
        private readonly VerifikasiLapanganService $verifikasiLapanganService,
    ) {}

    private function activeEvent(): Event
    {
        return Event::where('is_active', true)->first() ?? Event::firstOrFail();
    }

    public function index(Request $request, Kwarcab $kwarcab)
    {
        $event = $this->activeEvent();
        $detail = $this->rekapAdministrasiService->detailKwarcab($event, $kwarcab, $request->query('tab'));
        $requestedDocGroup = $request->query('dokumen');

        return view('panitia.administrasi-kwarcab', [
            'activeEvent' => $event,
            'kwarcab' => $kwarcab,
            'cleanName' => $detail['cleanName'],
            'kwarcabTitle' => $detail['kwarcabTitle'],
            'kontingenDocs' => $detail['kontingenDocs'],
            'putraData' => $detail['putraData'],
            'putriData' => $detail['putriData'],
            'kitLabels' => SyaratBerkasService::KIT_ITEMS,
            'initialTab' => $detail['initialTab'],
            'openParticipantId' => $request->query('peserta') ? (int) $request->query('peserta') : null,
            'openDocGroup' => in_array($requestedDocGroup, ['kwarcab', 'regu', 'bindamping'], true) ? $requestedDocGroup : null,
            'minAge' => $event->min_age_years ?? 11,
            'maxAge' => $event->max_age_years ?? 15,
            'isAdminOverride' => Auth::user()->role === 'admin_it',
        ]);
    }

    public function tampilkanRegu(Team $team)
    {
        return redirect()->route('panitia.administrasi.kwarcab', [
            'kwarcab' => $team->kwarcab_id,
            'tab' => $team->gender,
        ]);
    }

    public function tetapkanAdministrasiRegu(Request $request, Team $team)
    {
        $this->pastikanHakAksesKwarda('kelola_administrasi');

        $validated = $request->validate([
            'registration_status' => ['required', Rule::in(['draft', 'terkunci', 'tahap_1_revisi', 'tahap_1_sah', 'tahap_2_sah'])],
            'order_number' => ['nullable', 'integer', 'min:1', 'max:99'],
            'camp_plot' => ['nullable', 'string', 'max:64'],
            'simt_number' => ['nullable', 'string', 'max:64'],
            'simp_number' => ['nullable', 'string', 'max:64'],
        ]);

        $result = $this->verifikasiLapanganService->tetapkanAdministrasiRegu($team, $validated, Auth::user());
        if (! $result['ok']) {
            return back()->with('error', $result['error']);
        }

        return redirect()
            ->route('panitia.administrasi.kwarcab', ['kwarcab' => $team->kwarcab_id, 'tab' => $team->gender])
            ->with('success', 'Administrasi '.$result['display_name'].' berhasil disimpan.');
    }

    public function simpanChecklistPeserta(Request $request, Participant $participant)
    {
        $this->pastikanHakAksesKwarda('kelola_administrasi');

        $validated = $request->validate([
            'stage' => ['required', Rule::in(['berkas', 'lapangan'])],
            'documents' => ['required', 'array', 'min:1'],
            'documents.*' => ['required', 'integer', 'distinct'],
        ]);

        $this->verifikasiLapanganService->simpanChecklistPeserta($participant, $validated['stage'], $validated['documents'], Auth::user());
        $team = $participant->team;

        return redirect()->route('panitia.administrasi.kwarcab', [
            'kwarcab' => $team->kwarcab_id,
            'tab' => $team->gender,
            'peserta' => $participant->id,
        ])->with('success', 'Checklist validasi '.$validated['stage'].' berhasil disimpan.');
    }

    public function verifikasiPeserta(Request $request, Participant $participant)
    {
        $this->pastikanHakAksesKwarda('kelola_administrasi');

        $validated = $request->validate([
            'decision' => ['required', Rule::in(['sah', 'ditolak', 'diganti_cadangan'])],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $result = $this->verifikasiBerkasService->verifikasiPeserta($participant, $validated['decision'], $validated['note'] ?? null, Auth::user());

        return redirect()
            ->route('panitia.administrasi.kwarcab', [
                'kwarcab' => $result['kwarcab_id'],
                'tab' => $result['tab'],
                'peserta' => $result['peserta_id'],
            ])
            ->with('success', $participant->full_name.' ditandai: '.$result['label'].'.');
    }

    public function verifikasiLapanganSemua(Participant $participant)
    {
        $this->pastikanHakAksesKwarda('kelola_administrasi');

        $count = $this->verifikasiLapanganService->verifikasiLapanganSemua($participant, Auth::user());
        if ($count === 0) {
            return back()->with('error', 'Tidak ada berkas yang perlu disahkan fisik atau berkas online masih ada yang belum Valid.');
        }

        $team = $participant->team;

        return redirect()
            ->route('panitia.administrasi.kwarcab', [
                'kwarcab' => $team->kwarcab_id,
                'tab' => $team->gender,
                'peserta' => $participant->id,
            ])
            ->with('success', $count.' berkas fisik '.$participant->full_name.' dinyatakan Sesuai Fisik.');
    }

    public function verifikasiDokumen(Request $request, Document $document)
    {
        $this->pastikanHakAksesKwarda('kelola_administrasi');

        $stage = in_array($request->input('stage', 'berkas'), ['berkas', 'lapangan'], true)
            ? $request->input('stage', 'berkas')
            : 'berkas';

        $allowedDecisions = $stage === 'lapangan'
            ? ['sesuai_fisik', 'tidak_sesuai', 'valid', 'tolak']
            : ['valid', 'tolak'];

        $validated = $request->validate([
            'decision' => ['required', Rule::in($allowedDecisions)],
            'note' => ['nullable', 'string', 'max:300'],
        ]);

        $result = $this->verifikasiBerkasService->verifikasiDokumen(
            $document,
            $stage,
            $validated['decision'],
            $validated['note'] ?? null,
            (string) $request->input('tab', 'putra'),
            Auth::user()
        );

        if (! $result['ok']) {
            return back()->with('error', $result['error']);
        }

        if ($result['kwarcab_id']) {
            return redirect()
                ->route('panitia.administrasi.kwarcab', array_filter([
                    'kwarcab' => $result['kwarcab_id'],
                    'tab' => $result['tab'],
                    'peserta' => $result['peserta_id'],
                    'dokumen' => $result['doc_group'],
                ]))
                ->with('success', 'Dokumen "'.$document->doc_label.'" dinyatakan '.$result['status_text'].'.');
        }

        return back()->with('success', 'Dokumen "'.$document->doc_label.'" dinyatakan '.$result['status_text'].'.');
    }

    public function simpanSerahTerimaKit(Request $request, Team $team)
    {
        $this->pastikanHakAksesKwarda('kelola_administrasi');

        $validated = $request->validate([
            'kit_receiver_name' => ['required', 'string', 'max:120'],
            'simp_number' => ['nullable', 'string', 'max:64'],
            'kit_items' => ['required', 'array', 'min:1'],
            'kit_items.*' => ['string', Rule::in(array_keys(SyaratBerkasService::KIT_ITEMS))],
        ]);

        $displayName = $this->verifikasiLapanganService->simpanSerahTerimaKit($team, $validated, Auth::user());

        return redirect()
            ->route('panitia.administrasi.kwarcab', ['kwarcab' => $team->kwarcab_id, 'tab' => $team->gender])
            ->with('success', 'Checklist serah terima Kit Peserta '.$displayName.' tercatat.');
    }

    public function unduhBerkasRegu(Team $team)
    {
        $this->pastikanHakAksesKwarda('kelola_administrasi');

        $zip = $this->rekapAdministrasiService->buatBundelZipRegu($team);
        if (! $zip['ok']) {
            return back()->with('error', $zip['error']);
        }

        return response()->download($zip['path'], $zip['name'], [
            'Content-Type' => 'application/zip',
            'Cache-Control' => 'private, no-store',
        ])->deleteFileAfterSend(true);
    }
}
