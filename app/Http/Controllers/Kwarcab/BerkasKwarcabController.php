<?php

namespace App\Http\Controllers\Kwarcab;

use App\Http\Controllers\Controller;
use App\Models\ContingentLeader;
use App\Models\Document;
use App\Models\Event;
use App\Models\Kwarcab;
use App\Models\Participant;
use App\Models\Team;
use App\Models\TeamAdvisor;
use App\Services\Administrasi\IdentitasKontingenService;
use App\Services\Administrasi\JadwalPendaftaranService;
use App\Services\Administrasi\UnggahBerkasService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BerkasKwarcabController extends Controller
{
    public function __construct(
        private readonly IdentitasKontingenService $identitasKontingenService,
        private readonly JadwalPendaftaranService $jadwalPendaftaranService,
        private readonly UnggahBerkasService $unggahBerkasService,
    ) {}

    public function unggah(Request $request, Document $document)
    {
        $user = Auth::user();
        $event = Event::where('is_active', true)->first() ?? Event::firstOrFail();
        $kwarcab = $this->identitasKontingenService->resolveKwarcabForUser($user);
        $owner = $document->documentable;

        $ownerTeam = null;
        $ownerKwarcabId = null;

        if ($owner instanceof Kwarcab) {
            $ownerKwarcabId = $owner->id;
        } elseif ($owner instanceof ContingentLeader) {
            $ownerKwarcabId = $owner->kwarcab_id;
        } elseif ($owner instanceof Team) {
            $ownerTeam = $owner;
            $ownerKwarcabId = $owner->kwarcab_id;
        } elseif ($owner instanceof TeamAdvisor) {
            $ownerTeam = $owner->team;
            $ownerKwarcabId = $ownerTeam?->kwarcab_id;
        } elseif ($owner instanceof Participant) {
            $ownerTeam = $owner->team;
            $ownerKwarcabId = $ownerTeam?->kwarcab_id;
        }

        if ((int) $ownerKwarcabId !== (int) $kwarcab->id) {
            abort(403);
        }

        $window = $this->jadwalPendaftaranService->registrationWindowState($event);
        $isReuploadRejected = $document->stage1_status === 'tolak';
        $teamEditable = $ownerTeam ? $this->jadwalPendaftaranService->canKwarcabEditTeam($ownerTeam, $event) : $window['open'];

        if (! $teamEditable && ! $isReuploadRejected) {
            return back()->with('error', 'Berkas ini sudah dikunci atau diverifikasi. Hubungi Panitia Kwarda jika membutuhkan perbaikan.');
        }

        if ($document->stage1_status === 'valid') {
            return back()->with('error', 'Dokumen yang sudah berstatus Valid tidak dapat diubah lagi oleh Kwarcab.');
        }

        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $this->unggahBerkasService->unggah($document, $validated['file'], $kwarcab, $ownerTeam, $owner, $request->input('tab'), $user);

        if ($owner instanceof Kwarcab) {
            return redirect()
                ->route('kwarcab.data.index')
                ->with('success', 'Dokumen "'.$document->doc_label.'" berhasil diunggah.');
        }

        if ($owner instanceof ContingentLeader) {
            return redirect()
                ->route('kwarcab.pinkoncab.index', ['tab' => $owner->gender])
                ->with('success', 'Dokumen "'.$document->doc_label.'" berhasil diunggah.');
        }

        if ($owner instanceof TeamAdvisor) {
            return redirect()
                ->route('kwarcab.bindamping.index', ['tab' => $ownerTeam?->gender ?? 'putra'])
                ->with('success', 'Dokumen "'.$document->doc_label.'" berhasil diunggah.');
        }

        $targetGender = $ownerTeam?->gender ?? ($request->input('tab') === 'putri' ? 'putri' : 'putra');

        return redirect()
            ->route('kwarcab.pendaftaran.regu', array_filter([
                'gender' => $targetGender,
                'peserta' => $owner instanceof Participant ? $owner->id : null,
            ]))
            ->with('success', 'Dokumen "'.$document->doc_label.'" berhasil diunggah.');
    }

    public function unggahBatchPeserta(Request $request, Participant $participant)
    {
        $user = Auth::user();
        $event = Event::where('is_active', true)->first() ?? Event::firstOrFail();
        $kwarcab = $this->identitasKontingenService->resolveKwarcabForUser($user);
        $team = $participant->team;

        if (! $team || (int) $team->kwarcab_id !== (int) $kwarcab->id) {
            abort(403);
        }

        $teamEditable = $this->jadwalPendaftaranService->canKwarcabEditTeam($team, $event);

        $validated = $request->validate([
            'files' => ['required', 'array', 'min:1'],
            'files.*' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $savedCount = $this->unggahBerkasService->unggahBatchPeserta($participant, $team, $kwarcab, $validated['files'], $teamEditable, $user);

        if ($savedCount === 0) {
            return back()->with('error', 'Tidak ada berkas yang dapat diperbarui pada peserta ini.');
        }

        return redirect()
            ->route('kwarcab.pendaftaran.regu', [
                'gender' => $team->gender,
                'peserta' => $participant->id,
            ])
            ->with('success', $savedCount.' berkas untuk '.$participant->full_name.' berhasil diunggah.');
    }

    public function unggahBatchRegu(Request $request, Team $team)
    {
        $user = Auth::user();
        $event = Event::where('is_active', true)->first() ?? Event::firstOrFail();
        $kwarcab = $this->identitasKontingenService->resolveKwarcabForUser($user);

        if ((int) $team->kwarcab_id !== (int) $kwarcab->id) {
            abort(403);
        }

        $teamEditable = $this->jadwalPendaftaranService->canKwarcabEditTeam($team, $event);

        $validated = $request->validate([
            'files' => ['required', 'array', 'min:1'],
            'files.*' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $savedCount = $this->unggahBerkasService->unggahBatchRegu($team, $kwarcab, $validated['files'], $teamEditable, $user);

        if ($savedCount === 0) {
            return back()->with('error', 'Tidak ada dokumen sekolah yang dapat diperbarui.');
        }

        return redirect()
            ->route('kwarcab.pendaftaran.regu', [
                'gender' => $team->gender,
                'dokumen' => 'sekolah',
            ])
            ->with('success', $savedCount.' dokumen sekolah berhasil diunggah.');
    }

    public function unggahBatchKwarcab(Request $request)
    {
        $user = Auth::user();
        $event = Event::where('is_active', true)->first() ?? Event::firstOrFail();
        $kwarcab = $this->identitasKontingenService->resolveKwarcabForUser($user);
        $teams = $kwarcab->teams()->where('event_id', $event->id)->get();
        $window = $this->jadwalPendaftaranService->registrationWindowState($event);
        $editable = $teams->isEmpty()
            ? $window['open']
            : $teams->every(fn (Team $item) => $this->jadwalPendaftaranService->canKwarcabEditTeam($item, $event));

        $validated = $request->validate([
            'files' => ['required', 'array', 'min:1'],
            'files.*' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $savedCount = $this->unggahBerkasService->unggahBatchKwarcab($kwarcab, $validated['files'], $editable, $user);

        if ($savedCount === 0) {
            return back()->with('error', 'Tidak ada dokumen Kwarcab yang dapat diperbarui.');
        }

        return redirect()
            ->route('kwarcab.data.index')
            ->with('success', $savedCount.' dokumen wajib Kwarcab berhasil diunggah.');
    }

    public function unggahBatchBindamping(Request $request, Team $team)
    {
        $user = Auth::user();
        $event = Event::where('is_active', true)->first() ?? Event::firstOrFail();
        $kwarcab = $this->identitasKontingenService->resolveKwarcabForUser($user);

        if ((int) $team->kwarcab_id !== (int) $kwarcab->id) {
            abort(403);
        }

        $advisor = $team->advisor;
        if (! $advisor) {
            return back()->with('error', 'Simpan biodata Pembina Pendamping terlebih dahulu sebelum mengunggah dokumen.');
        }

        $teamEditable = $this->jadwalPendaftaranService->canKwarcabEditTeam($team, $event);

        $validated = $request->validate([
            'files' => ['required', 'array', 'min:1'],
            'files.*' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $savedCount = $this->unggahBerkasService->unggahBatchBindamping($advisor, $team, $kwarcab, $validated['files'], $teamEditable, $user);

        if ($savedCount === 0) {
            return back()->with('error', 'Tidak ada dokumen Bindamping yang dapat diperbarui.');
        }

        return redirect()
            ->route('kwarcab.bindamping.index', ['tab' => $team->gender])
            ->with('success', $savedCount.' dokumen Bindamping '.($team->gender === 'putra' ? 'Putra' : 'Putri').' berhasil diunggah.');
    }

    public function unggahBatchPinkoncab(Request $request, string $gender)
    {
        $user = Auth::user();
        $event = Event::where('is_active', true)->first() ?? Event::firstOrFail();
        $kwarcab = $this->identitasKontingenService->resolveKwarcabForUser($user);

        $leader = ContingentLeader::where('event_id', $event->id)
            ->where('kwarcab_id', $kwarcab->id)
            ->where('gender', $gender)
            ->first();

        if (! $leader) {
            return back()->with('error', 'Simpan biodata Pimpinan Kontingen terlebih dahulu sebelum mengunggah dokumen.');
        }

        $team = Team::where('event_id', $event->id)
            ->where('kwarcab_id', $kwarcab->id)
            ->where('gender', $gender)
            ->first();
        $window = $this->jadwalPendaftaranService->registrationWindowState($event);
        $editable = $team
            ? $this->jadwalPendaftaranService->canKwarcabEditTeam($team, $event)
            : $window['open'];

        $validated = $request->validate([
            'files' => ['required', 'array', 'min:1'],
            'files.*' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $savedCount = $this->unggahBerkasService->unggahBatchPinkoncab($leader, $team, $kwarcab, $gender, $validated['files'], $editable, $user);

        if ($savedCount === 0) {
            return back()->with('error', 'Tidak ada dokumen Pinkoncab yang dapat diperbarui.');
        }

        return redirect()
            ->route('kwarcab.pinkoncab.index', ['tab' => $gender])
            ->with('success', $savedCount.' dokumen Pinkoncab '.($gender === 'putra' ? 'Putra' : 'Putri').' berhasil diunggah.');
    }
}
