<?php

namespace App\Http\Controllers\Kwarda;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\RegistrationAppeal;
use App\Models\RegistrationTemplate;
use App\Services\Administrasi\IdentitasKontingenService;
use App\Services\Administrasi\JadwalPendaftaranService;
use App\Services\Notifikasi\LogAktivitasService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ManajemenPendaftaranController extends Controller
{
    public function __construct(
        private readonly JadwalPendaftaranService $jadwalPendaftaranService,
        private readonly IdentitasKontingenService $identitasKontingenService,
        private readonly LogAktivitasService $logAktivitasService,
    ) {}

    private function activeEvent(): Event
    {
        return Event::where('is_active', true)->first() ?? Event::firstOrFail();
    }

    public function index()
    {
        $event = $this->activeEvent();
        $window = $this->jadwalPendaftaranService->registrationWindowState($event);
        $templates = RegistrationTemplate::with('uploader')
            ->where('event_id', $event->id)
            ->orderBy('sort_order')
            ->get();
        $appeals = RegistrationAppeal::with(['team.kwarcab', 'participant', 'requester', 'reviewer'])
            ->where('event_id', $event->id)
            ->latest()
            ->get();

        return view('kwarda.pendaftaran', [
            'activeEvent' => $event,
            'window' => $window,
            'templates' => $templates,
            'appeals' => $appeals,
        ]);
    }

    public function perbaruiJadwal(Request $request)
    {
        if (Auth::user()?->role !== 'admin_it') {
            abort(403, 'Pengaturan jadwal buka/tutup pendaftaran hanya dikelola oleh Admin IT.');
        }

        $validated = $request->validate([
            'registration_open_at' => ['required', 'date'],
            'registration_close_at' => ['required', 'date', 'after:registration_open_at'],
            'min_age_years' => ['required', 'integer', 'min:9', 'max:14'],
            'max_age_years' => ['required', 'integer', 'min:12', 'max:17', 'gte:min_age_years'],
        ]);

        $this->jadwalPendaftaranService->perbaruiJadwal($this->activeEvent(), $validated, Auth::user());

        return redirect()->route('kwarda.pendaftaran.index')->with('success', 'Jadwal pendaftaran dan syarat usia berhasil diperbarui.');
    }

    public function simpanTemplate(Request $request)
    {
        $this->pastikanHakAksesKwarda('kelola_pendaftaran');

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', Rule::in(['juknis', 'kontingen', 'regu', 'bindamping', 'peserta'])],
            'description' => ['nullable', 'string', 'max:400'],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
            'is_required' => ['nullable', 'boolean'],
        ]);

        $tpl = $this->jadwalPendaftaranService->simpanTemplate(
            $this->activeEvent(),
            $validated,
            $validated['file'],
            $request->boolean('is_required', true),
            Auth::user()
        );

        return redirect()->route('kwarda.pendaftaran.index')->with('success', 'Template "'.$tpl->title.'" berhasil ditambahkan.');
    }

    public function ubahStatusTemplate(RegistrationTemplate $template)
    {
        $this->pastikanHakAksesKwarda('kelola_pendaftaran');

        $this->jadwalPendaftaranService->ubahStatusTemplate($template);

        return redirect()->route('kwarda.pendaftaran.index')->with('success', 'Status template diperbarui.');
    }

    public function hapusTemplate(RegistrationTemplate $template)
    {
        $this->pastikanHakAksesKwarda('kelola_pendaftaran');

        $title = $this->jadwalPendaftaranService->hapusTemplate($template, Auth::user());

        return redirect()->route('kwarda.pendaftaran.index')->with('success', 'Template "'.$title.'" dihapus (masuk Arsip Admin IT).');
    }

    public function putuskanSanggahan(Request $request, RegistrationAppeal $appeal)
    {
        $this->pastikanHakAksesKwarda('kelola_pendaftaran');

        $validated = $request->validate([
            'decision' => ['required', Rule::in(['disetujui', 'ditolak'])],
            'review_note' => ['nullable', 'string', 'max:350'],
        ]);

        $note = $validated['review_note'] ?? null;
        $appeal->update([
            'status' => $validated['decision'],
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
            'review_note' => $note,
        ]);

        if ($validated['decision'] === 'disetujui' && $appeal->team) {
            $appeal->team->update([
                'is_unlocked_for_revision' => true,
                'registration_status' => 'tahap_1_revisi',
            ]);
        }

        $kwName = $this->identitasKontingenService->kwarcabTitle($appeal->team?->kwarcab?->name);
        $this->logAktivitasService->catatLog(
            'keputusan_sanggahan',
            Auth::user()->name.($validated['decision'] === 'disetujui' ? ' menyetujui' : ' menolak').' sanggahan '.$kwName.($note ? ' ('.$note.')' : '').'.',
            $validated['decision'] === 'ditolak' ? 'error' : 'berhasil',
            RegistrationAppeal::class,
            $appeal->id
        );

        return back()->with('success', 'Keputusan sanggahan untuk '.$kwName.' berhasil disimpan.');
    }
}
