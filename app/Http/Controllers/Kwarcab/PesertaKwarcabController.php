<?php

namespace App\Http\Controllers\Kwarcab;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Participant;
use App\Models\Team;
use App\Services\Administrasi\IdentitasKontingenService;
use App\Services\Administrasi\JadwalPendaftaranService;
use App\Services\Administrasi\PendaftaranPesertaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PesertaKwarcabController extends Controller
{
    public function __construct(
        private readonly IdentitasKontingenService $identitasKontingenService,
        private readonly JadwalPendaftaranService $jadwalPendaftaranService,
        private readonly PendaftaranPesertaService $pendaftaranPesertaService,
    ) {}

    private function activeEvent(): Event
    {
        return Event::where('is_active', true)->first() ?? Event::firstOrFail();
    }

    public function simpan(Request $request, Team $team)
    {
        $user = Auth::user();
        $event = $this->activeEvent();
        $kwarcab = $this->identitasKontingenService->resolveKwarcabForUser($user);

        if ($team->kwarcab_id !== $kwarcab->id) {
            abort(403);
        }

        if (! $this->jadwalPendaftaranService->canKwarcabEditTeam($team, $event)) {
            return back()->with('error', 'Pendaftaran regu sudah terkunci. Tidak dapat menambah peserta baru.');
        }

        $validated = $request->validate([
            'slot_number' => ['required', 'integer', 'min:1', 'max:8'],
            'full_name' => ['required', 'string', 'max:120'],
            'birth_date' => ['required', 'date'],
            'birth_place' => ['nullable', 'string', 'max:120'],
            'school_class' => ['nullable', 'string', 'max:30'],
            'gudep_number' => ['nullable', 'string', 'max:60'],
            'nisn' => ['required', 'digits:10'],
            'bpjs_number' => ['required', 'digits:13'],
            'kta_number' => ['nullable', 'string', 'max:40'],
            'sku_level' => ['nullable', Rule::in(['Ramu', 'Rakit', 'Terap'])],
            'health_notes' => ['nullable', 'string', 'max:600'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $result = $this->pendaftaranPesertaService->simpan($team, $kwarcab, $event, $validated, $request->file('photo'), $user);
        if (! $result['ok']) {
            return back()->with('error', $result['error'])->withInput();
        }

        $participant = $result['participant'];

        return redirect()
            ->route('kwarcab.pendaftaran.regu', ['gender' => $team->gender, 'peserta' => $participant->id])
            ->with('success', 'Peserta '.$participant->full_name.' disimpan. Silakan lengkapi unggahan berkasnya.');
    }

    public function perbarui(Request $request, Participant $participant)
    {
        $user = Auth::user();
        $event = $this->activeEvent();
        $kwarcab = $this->identitasKontingenService->resolveKwarcabForUser($user);
        $team = $participant->team;

        if (! $team || $team->kwarcab_id !== $kwarcab->id) {
            abort(403);
        }

        if (! $this->jadwalPendaftaranService->canKwarcabEditTeam($team, $event)) {
            return back()->with('error', 'Pendaftaran regu sudah terkunci. Biodata tidak dapat diubah.');
        }

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'birth_date' => ['required', 'date'],
            'birth_place' => ['nullable', 'string', 'max:120'],
            'school_class' => ['nullable', 'string', 'max:30'],
            'gudep_number' => ['nullable', 'string', 'max:60'],
            'nisn' => ['required', 'digits:10'],
            'bpjs_number' => ['required', 'digits:13'],
            'kta_number' => ['nullable', 'string', 'max:40'],
            'sku_level' => ['nullable', Rule::in(['Ramu', 'Rakit', 'Terap'])],
            'health_notes' => ['nullable', 'string', 'max:600'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $result = $this->pendaftaranPesertaService->perbarui($participant, $team, $kwarcab, $event, $validated, $request->file('photo'), $user);
        if (! $result['ok']) {
            return back()->with('error', $result['error'])->withInput();
        }

        return redirect()
            ->route('kwarcab.pendaftaran.regu', ['gender' => $team->gender, 'peserta' => $participant->id])
            ->with('success', 'Biodata '.$participant->full_name.' berhasil disimpan.');
    }

    public function hapus(Participant $participant)
    {
        $user = Auth::user();
        $kwarcab = $this->identitasKontingenService->resolveKwarcabForUser($user);
        $team = $participant->team;

        if (! $team || (int) $team->kwarcab_id !== (int) $kwarcab->id) {
            abort(403);
        }

        if ($team->registration_status !== 'draft' || $participant->stage1_status === 'sah') {
            return back()->with('error', 'Peserta hanya dapat dihapus saat status regu masih Draft dan belum disahkan Kwarda.');
        }

        $gender = $team->gender;
        $name = $this->pendaftaranPesertaService->hapus($participant, $team, $kwarcab, $user);

        return redirect()
            ->route('kwarcab.pendaftaran.regu', ['gender' => $gender])
            ->with('success', 'Peserta draft "'.$name.'" berhasil dihapus dari slot.');
    }
}
