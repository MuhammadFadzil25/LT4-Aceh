<?php

namespace App\Services\AdminIT;

use App\Models\Document;
use App\Models\Event;
use App\Models\Kwarcab;
use App\Models\Participant;
use App\Models\Team;
use App\Models\TeamAdvisor;
use App\Models\User;
use App\Services\Administrasi\IdentitasKontingenService;
use App\Services\Administrasi\SinkronisasiStatusService;
use App\Services\Administrasi\SyaratBerkasService;
use App\Services\Administrasi\ValidasiSistemService;
use App\Services\Notifikasi\LogAktivitasService;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class PusatKendaliService
{
    public function __construct(
        private readonly IdentitasKontingenService $identitasKontingenService,
        private readonly SyaratBerkasService $syaratBerkasService,
        private readonly ValidasiSistemService $validasiSistemService,
        private readonly SinkronisasiStatusService $sinkronisasiStatusService,
        private readonly LogAktivitasService $logAktivitasService,
    ) {}

    /**
     * @param  array<string, mixed>  $validated
     * @return array{ok: bool, error?: string, participant?: Participant}
     */
    public function simpanPeserta(Event $event, array $validated, User $actor): array
    {
        $team = Team::with('kwarcab')->findOrFail($validated['team_id']);
        $slot = (int) $validated['slot_number'];

        if (Participant::where('team_id', $team->id)->where('slot_number', $slot)->exists()) {
            return ['ok' => false, 'error' => 'Slot #'.$slot.' pada regu tersebut sudah terisi.'];
        }

        $dupNisn = Participant::where('nisn', $validated['nisn'])
            ->where('stage1_status', '!=', 'diganti_cadangan')
            ->whereHas('team', fn ($q) => $q->where('event_id', $event->id))
            ->exists();
        if ($dupNisn) {
            return ['ok' => false, 'error' => 'NISN '.$validated['nisn'].' sudah dipakai peserta aktif lain.'];
        }

        $cleanName = $this->identitasKontingenService->cleanRegionName($team->kwarcab?->name);
        $genderLabel = $team->gender === 'putra' ? 'Putra' : 'Putri';
        $slotType = $slot <= 8 ? 'inti' : 'cadangan';
        $slotLabel = $slot === 1
            ? $cleanName.' '.$genderLabel.' 1 (PINRU)'
            : ($slot <= 8
                ? $cleanName.' '.$genderLabel.' '.$slot
                : $cleanName.' '.$genderLabel.' Cadangan '.($slot - 8));

        try {
            $participant = DB::transaction(function () use ($team, $slot, $slotType, $slotLabel, $validated) {
                return Participant::create([
                    'team_id' => $team->id,
                    'slot_number' => $slot,
                    'slot_type' => $slotType,
                    'is_pinru' => $slot === 1,
                    'slot_label' => $slotLabel,
                    'participant_number' => $team->participant_number_prefix
                        ? $team->participant_number_prefix.'-'.str_pad((string) $slot, 2, '0', STR_PAD_LEFT)
                        : null,
                    'full_name' => $validated['full_name'],
                    'birth_date' => $validated['birth_date'],
                    'nisn' => $validated['nisn'],
                    'bpjs_number' => $validated['bpjs_number'],
                    'kta_number' => ($validated['kta_number'] ?? null) ?: null,
                    'sku_level' => ($validated['sku_level'] ?? null) ?: 'Rakit',
                    'stage1_status' => 'menunggu',
                    'stage2_status' => 'belum_daftar_ulang',
                ]);
            });
        } catch (QueryException) {
            return ['ok' => false, 'error' => 'Slot #'.$slot.' pada regu tersebut baru saja terisi.'];
        }

        $this->syaratBerkasService->ensureDocumentsForParticipant($participant);

        $this->logAktivitasService->catatLog(
            'admin_tambah_peserta',
            $actor->name.' menambahkan peserta '.$participant->full_name.' pada '.$team->code.'.',
            'berhasil',
            Participant::class,
            $participant->id,
            actor: $actor
        );

        return ['ok' => true, 'participant' => $participant];
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    public function perbaruiPeserta(Participant $participant, array $validated, User $actor): void
    {
        $participant->update([
            'full_name' => $validated['full_name'],
            'birth_date' => $validated['birth_date'],
            'nisn' => $validated['nisn'],
            'bpjs_number' => $validated['bpjs_number'],
            'kta_number' => ($validated['kta_number'] ?? null) ?: null,
            'sku_level' => ($validated['sku_level'] ?? null) ?: $participant->sku_level,
            'stage1_status' => $validated['stage1_status'],
            'stage2_status' => $validated['stage2_status'],
        ]);

        if ($team = $participant->team) {
            $this->sinkronisasiStatusService->syncTeam($team);
        }

        $this->logAktivitasService->catatLog(
            'admin_ubah_peserta',
            $actor->name.' memperbarui biodata/status peserta '.$participant->full_name.'.',
            'berhasil',
            Participant::class,
            $participant->id,
            actor: $actor
        );
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    public function perbaruiRegu(Team $team, array $validated, User $actor): void
    {
        $team->update([
            'name' => $validated['name'],
            'school_name' => ($validated['school_name'] ?? null) ?: null,
            'order_number' => $validated['order_number'] ?? $team->order_number,
            'camp_plot' => ($validated['camp_plot'] ?? null) ?: null,
            'registration_status' => $validated['registration_status'],
        ]);

        $this->logAktivitasService->catatLog(
            'admin_ubah_regu',
            $actor->name.' mengubah data regu '.$team->code.' ('.$team->name.').',
            'berhasil',
            Team::class,
            $team->id,
            actor: $actor
        );
    }

    public function resetVerifikasiDokumen(Document $document, string $note, User $actor): void
    {
        $document->update([
            'stage1_status' => 'menunggu',
            'stage1_note' => 'Dibuka kembali oleh Admin IT: '.$note,
            'verified_by' => null,
            'verified_at' => null,
            'stage2_status' => 'belum_cek',
            'stage2_note' => null,
            'stage2_verified_by' => null,
            'stage2_verified_at' => null,
        ]);

        $owner = $document->documentable;
        if ($owner instanceof Participant) {
            $this->sinkronisasiStatusService->syncParticipant($owner);
            if ($owner->team) {
                $this->sinkronisasiStatusService->syncTeam($owner->team);
            }
        } elseif ($owner instanceof TeamAdvisor) {
            $this->sinkronisasiStatusService->syncAdvisor($owner);
            if ($owner->team) {
                $this->sinkronisasiStatusService->syncTeam($owner->team);
            }
        } elseif ($owner instanceof Team) {
            $this->sinkronisasiStatusService->syncTeam($owner);
        } elseif ($owner instanceof Kwarcab) {
            foreach ($owner->teams as $t) {
                $this->sinkronisasiStatusService->syncTeam($t);
            }
        }

        $this->logAktivitasService->catatLog(
            'admin_buka_kunci_dokumen',
            $actor->name.' membuka kunci validasi dokumen "'.$document->doc_label.'" ('.$note.').',
            'berhasil',
            Document::class,
            $document->id,
            ['note' => $note],
            $actor
        );
    }

    public function hapusPeserta(Participant $participant, User $actor): string
    {
        $team = $participant->team;
        $name = $participant->full_name;
        $slotLabel = $participant->slot_label;

        $participant->delete();

        if ($team) {
            $this->sinkronisasiStatusService->syncTeam($team);
        }

        $this->logAktivitasService->catatLog(
            'admin_hapus_peserta',
            $actor->name.' mengarsipkan peserta (soft delete) '.$name.' ('.$slotLabel.').',
            'berhasil',
            Participant::class,
            $participant->id,
            actor: $actor
        );

        return $name;
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array{ok: bool, error?: string}
     */
    public function gantiPesertaDarurat(Participant $participant, array $validated, User $actor): array
    {
        $team = $participant->team()->with(['event', 'kwarcab'])->firstOrFail();
        $event = $team->event;

        $ageCheck = $this->validasiSistemService->evaluateAge(Carbon::parse($validated['birth_date']), $event);
        if (! $ageCheck['valid']) {
            $this->logAktivitasService->catatLog(
                'gagal_ganti_peserta_usia',
                'Penggantian peserta Hari-H ditolak sistem untuk '.$validated['full_name'].': '.$ageCheck['label'],
                'error',
                Participant::class,
                $participant->id,
                actor: $actor
            );

            return ['ok' => false, 'error' => 'Penggantian ditolak: '.$ageCheck['label']];
        }

        $dupNisn = Participant::query()
            ->where('id', '!=', $participant->id)
            ->where('nisn', $validated['nisn'])
            ->where('stage1_status', '!=', 'diganti_cadangan')
            ->whereHas('team', fn ($q) => $q->where('event_id', $event->id))
            ->exists();
        if ($dupNisn) {
            return ['ok' => false, 'error' => 'NISN '.$validated['nisn'].' sudah terdaftar pada peserta aktif lain.'];
        }

        $dupBpjs = Participant::query()
            ->where('id', '!=', $participant->id)
            ->where('bpjs_number', $validated['bpjs_number'])
            ->where('stage1_status', '!=', 'diganti_cadangan')
            ->whereHas('team', fn ($q) => $q->where('event_id', $event->id))
            ->exists();
        if ($dupBpjs) {
            return ['ok' => false, 'error' => 'Nomor BPJS '.$validated['bpjs_number'].' sudah terdaftar pada peserta aktif lain.'];
        }

        $oldName = $participant->full_name;
        $participant->update([
            'full_name' => $validated['full_name'],
            'birth_date' => $validated['birth_date'],
            'nisn' => $validated['nisn'],
            'bpjs_number' => $validated['bpjs_number'],
            'kta_number' => ($validated['kta_number'] ?? null) ?: $participant->kta_number,
            'replacement_letter_number' => $validated['replacement_letter_number'],
            'is_emergency_replacement' => true,
            'stage1_status' => 'menunggu',
            'stage2_status' => 'belum_daftar_ulang',
        ]);

        $this->syaratBerkasService->ensureDocumentsForParticipant($participant);
        $participant->documents()->update([
            'stage1_status' => 'valid',
            'stage1_note' => 'Dokumen dasar disesuaikan penggantian resmi Hari-H No. '.$validated['replacement_letter_number'],
            'verified_by' => $actor->id,
            'verified_at' => now(),
            'stage2_status' => 'belum_cek',
            'stage2_note' => 'Wajib verifikasi dokumen fisik peserta pengganti di Posko Saree',
            'stage2_verified_by' => null,
            'stage2_verified_at' => null,
        ]);

        $this->sinkronisasiStatusService->syncParticipant($participant);
        $this->sinkronisasiStatusService->syncTeam($team);

        $this->logAktivitasService->catatLog(
            'ganti_peserta_hari_h',
            $actor->name.' mengganti '.$oldName.' -> '.$validated['full_name'].' (Surat Resmi No. '.$validated['replacement_letter_number'].') dan mengirim ke antrean Validasi Lapangan Hari-H.',
            'berhasil',
            Participant::class,
            $participant->id,
            [
                'team_id' => $team->id,
                'letter_number' => $validated['replacement_letter_number'],
            ],
            $actor
        );

        return ['ok' => true];
    }
}
