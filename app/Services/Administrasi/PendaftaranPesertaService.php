<?php

namespace App\Services\Administrasi;

use App\Models\Event;
use App\Models\Kwarcab;
use App\Models\Participant;
use App\Models\Team;
use App\Models\User;
use App\Services\Notifikasi\LogAktivitasService;
use App\Services\Notifikasi\NotifikasiSistemService;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PendaftaranPesertaService
{
    public function __construct(
        private readonly SyaratBerkasService $syaratBerkasService,
        private readonly IdentitasKontingenService $identitasKontingenService,
        private readonly ValidasiSistemService $validasiSistemService,
        private readonly SinkronisasiStatusService $sinkronisasiStatusService,
        private readonly LogAktivitasService $logAktivitasService,
        private readonly NotifikasiSistemService $notifikasiSistemService,
    ) {}

    /**
     * @param  array<string, mixed>  $validated
     * @return array{ok: bool, error?: string, participant?: Participant}
     */
    public function simpan(Team $team, Kwarcab $kwarcab, Event $event, array $validated, ?UploadedFile $photo, User $actor): array
    {
        if (blank($team->school_name) || blank($team->school_gudep_number)) {
            return ['ok' => false, 'error' => 'Isi Asal Sekolah dan Nomor Gugusdepan terlebih dahulu sebelum mendaftarkan peserta.'];
        }

        $ageCheck = $this->validasiSistemService->evaluateAge(Carbon::parse($validated['birth_date']), $event);
        if (! $ageCheck['valid']) {
            return ['ok' => false, 'error' => 'Peserta gagal ditambahkan: '.$ageCheck['label']];
        }

        $nisnDup = Participant::query()
            ->where('nisn', $validated['nisn'])
            ->where('stage1_status', '!=', 'diganti_cadangan')
            ->whereHas('team', fn ($q) => $q->where('event_id', $event->id))
            ->exists();
        if ($nisnDup) {
            return ['ok' => false, 'error' => 'NISN '.$validated['nisn'].' sudah terdaftar pada peserta aktif lain di LT-IV Aceh.'];
        }

        $bpjsDup = Participant::query()
            ->where('bpjs_number', $validated['bpjs_number'])
            ->where('stage1_status', '!=', 'diganti_cadangan')
            ->whereHas('team', fn ($q) => $q->where('event_id', $event->id))
            ->exists();
        if ($bpjsDup) {
            return ['ok' => false, 'error' => 'No. BPJS '.$validated['bpjs_number'].' sudah terdaftar pada peserta aktif lain.'];
        }

        $slot = (int) $validated['slot_number'];
        if ($team->participants()->where('slot_number', $slot)->where('stage1_status', '!=', 'diganti_cadangan')->exists()) {
            return ['ok' => false, 'error' => 'Slot peserta nomor '.$slot.' sudah terisi.'];
        }

        $isCadangan = $slot > 6;
        $shortArea = $this->identitasKontingenService->cleanRegionName($kwarcab->name);
        $genderTitle = $team->gender === 'putra' ? 'Putra' : 'Putri';
        $slotLabel = $isCadangan
            ? $shortArea.' '.$genderTitle.' Cadangan '.($slot - 6)
            : $shortArea.' '.$genderTitle.' '.$slot.($slot === 1 ? ' (PINRU)' : '');

        $photoPath = $photo ? $photo->store('foto/peserta/kwarcab-'.$kwarcab->code, 'local') : null;

        $payload = [
            'team_id' => $team->id,
            'slot_number' => $slot,
            'slot_type' => $isCadangan ? 'cadangan' : 'inti',
            'is_pinru' => $slot === 1,
            'slot_label' => $slotLabel,
            'participant_number' => $team->participant_number_prefix
                ? $team->participant_number_prefix.'-'.str_pad((string) $slot, 2, '0', STR_PAD_LEFT)
                : null,
            'full_name' => $validated['full_name'],
            'birth_date' => $validated['birth_date'],
            'birth_place' => $validated['birth_place'] ?? null,
            'school_class' => $validated['school_class'] ?? null,
            'gudep_number' => filled($validated['gudep_number'] ?? null) ? $validated['gudep_number'] : $team->school_gudep_number,
            'nisn' => $validated['nisn'],
            'bpjs_number' => $validated['bpjs_number'],
            'photo_path' => $photoPath,
            'kta_number' => $validated['kta_number'] ?? null,
            'sku_level' => filled($validated['sku_level'] ?? null) ? $validated['sku_level'] : 'Rakit',
            'stage1_status' => 'menunggu',
            'stage2_status' => 'belum_daftar_ulang',
        ];

        if (Schema::hasColumn('participants', 'health_notes')) {
            $payload['health_notes'] = filled($validated['health_notes'] ?? null) ? trim($validated['health_notes']) : null;
        }

        try {
            $participant = DB::transaction(function () use ($payload) {
                return Participant::create($payload);
            });
        } catch (UniqueConstraintViolationException) {
            return ['ok' => false, 'error' => 'Slot peserta nomor '.$slot.' baru saja terisi. Silakan pilih slot lain.'];
        } catch (QueryException $e) {
            report($e);

            return ['ok' => false, 'error' => 'Gagal menyimpan data peserta ke database. Pastikan migrasi terbaru sudah dijalankan.'];
        }

        $this->syaratBerkasService->ensureDocumentsForParticipant($participant);

        if ($photoPath && $photo) {
            $participant->documents()->where('doc_type', 'pas_foto')->update([
                'file_path' => $photoPath,
                'original_filename' => $photo->getClientOriginalName(),
                'mime_type' => $photo->getMimeType(),
                'file_size_bytes' => $photo->getSize(),
                'uploaded_by' => $actor->id,
                'uploaded_at' => now(),
            ]);
        }

        $this->sinkronisasiStatusService->syncParticipant($participant);

        $kwTitle = $this->identitasKontingenService->kwarcabTitle($kwarcab->name);
        $msg = $kwTitle.' menyimpan peserta '.$participant->full_name.' ('.$slotLabel.').';

        $this->logAktivitasService->catatLog('kwarcab_tambah_peserta', $msg, 'berhasil', Participant::class, $participant->id, actor: $actor);
        $this->notifikasiSistemService->kirimKeKwarda(
            'administrasi',
            'Peserta Baru Ditambahkan · '.$kwTitle,
            $msg,
            route('panitia.administrasi.kwarcab', ['kwarcab' => $kwarcab->id, 'tab' => $team->gender, 'peserta' => $participant->id], false),
            $actor
        );

        return ['ok' => true, 'participant' => $participant];
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array{ok: bool, error?: string}
     */
    public function perbarui(Participant $participant, Team $team, Kwarcab $kwarcab, Event $event, array $validated, ?UploadedFile $photo, User $actor): array
    {
        $ageCheck = $this->validasiSistemService->evaluateAge(Carbon::parse($validated['birth_date']), $event);
        if (! $ageCheck['valid']) {
            return ['ok' => false, 'error' => 'Perubahan ditolak: '.$ageCheck['label']];
        }

        $nisnDup = Participant::query()
            ->where('id', '!=', $participant->id)
            ->where('nisn', $validated['nisn'])
            ->where('stage1_status', '!=', 'diganti_cadangan')
            ->whereHas('team', fn ($q) => $q->where('event_id', $event->id))
            ->exists();
        if ($nisnDup) {
            return ['ok' => false, 'error' => 'NISN '.$validated['nisn'].' sudah dipakai peserta aktif lain.'];
        }

        $bpjsDup = Participant::query()
            ->where('id', '!=', $participant->id)
            ->where('bpjs_number', $validated['bpjs_number'])
            ->where('stage1_status', '!=', 'diganti_cadangan')
            ->whereHas('team', fn ($q) => $q->where('event_id', $event->id))
            ->exists();
        if ($bpjsDup) {
            return ['ok' => false, 'error' => 'No. BPJS '.$validated['bpjs_number'].' sudah dipakai peserta aktif lain.'];
        }

        $photoPath = $participant->photo_path;
        if ($photo) {
            $photoPath = $photo->store('foto/peserta/kwarcab-'.$kwarcab->code, 'local');
            $participant->documents()->where('doc_type', 'pas_foto')->update([
                'file_path' => $photoPath,
                'original_filename' => $photo->getClientOriginalName(),
                'mime_type' => $photo->getMimeType(),
                'file_size_bytes' => $photo->getSize(),
                'uploaded_by' => $actor->id,
                'uploaded_at' => now(),
                'stage1_status' => 'menunggu',
            ]);
        }

        $updateData = [
            'full_name' => $validated['full_name'],
            'birth_date' => $validated['birth_date'],
            'birth_place' => array_key_exists('birth_place', $validated) ? $validated['birth_place'] : $participant->birth_place,
            'school_class' => array_key_exists('school_class', $validated) ? $validated['school_class'] : $participant->school_class,
            'gudep_number' => filled($validated['gudep_number'] ?? null) ? $validated['gudep_number'] : ($participant->gudep_number ?: $team->school_gudep_number),
            'nisn' => $validated['nisn'],
            'bpjs_number' => $validated['bpjs_number'],
            'kta_number' => $validated['kta_number'] ?? $participant->kta_number,
            'sku_level' => filled($validated['sku_level'] ?? null) ? $validated['sku_level'] : ($participant->sku_level ?: 'Rakit'),
            'photo_path' => $photoPath,
        ];

        if (Schema::hasColumn('participants', 'health_notes')) {
            $updateData['health_notes'] = array_key_exists('health_notes', $validated) ? (filled($validated['health_notes']) ? trim($validated['health_notes']) : null) : $participant->health_notes;
        }

        $participant->update($updateData);

        $this->sinkronisasiStatusService->syncParticipant($participant);
        $this->sinkronisasiStatusService->syncTeam($team);

        $kwTitle = $this->identitasKontingenService->kwarcabTitle($kwarcab->name);
        $msg = $kwTitle.' memperbarui biodata peserta '.$participant->full_name.'.';

        $this->logAktivitasService->catatLog('kwarcab_ubah_peserta', $msg, 'berhasil', Participant::class, $participant->id, actor: $actor);
        $this->notifikasiSistemService->kirimKeKwarda(
            'administrasi',
            'Biodata Peserta Diperbarui · '.$kwTitle,
            $msg,
            route('panitia.administrasi.kwarcab', ['kwarcab' => $kwarcab->id, 'tab' => $team->gender, 'peserta' => $participant->id], false),
            $actor
        );

        return ['ok' => true];
    }

    public function hapus(Participant $participant, Team $team, Kwarcab $kwarcab, User $actor): string
    {
        $name = $participant->full_name;
        $slotLabel = $participant->slot_label;

        $participant->delete();
        $this->sinkronisasiStatusService->syncTeam($team);

        $kwTitle = $this->identitasKontingenService->kwarcabTitle($kwarcab->name);
        $this->logAktivitasService->catatLog(
            'kwarcab_hapus_peserta_draft',
            $kwTitle.' menghapus peserta draft '.$name.' ('.$slotLabel.').',
            'berhasil',
            Participant::class,
            $participant->id,
            actor: $actor
        );

        return $name;
    }
}
