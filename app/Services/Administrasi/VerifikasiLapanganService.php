<?php

namespace App\Services\Administrasi;

use App\Models\Document;
use App\Models\Participant;
use App\Models\Team;
use App\Models\User;
use App\Services\Notifikasi\LogAktivitasService;
use App\Services\Notifikasi\NotifikasiSistemService;
use Illuminate\Support\Facades\DB;

class VerifikasiLapanganService
{
    public function __construct(
        private readonly IdentitasKontingenService $identitasKontingenService,
        private readonly SinkronisasiStatusService $sinkronisasiStatusService,
        private readonly LogAktivitasService $logAktivitasService,
        private readonly NotifikasiSistemService $notifikasiSistemService,
    ) {}

    /**
     * @param  array<string, mixed>  $validated
     * @return array{ok: bool, error?: string, display_name?: string}
     */
    public function tetapkanAdministrasiRegu(Team $team, array $validated, User $actor): array
    {
        $orderNo = $validated['order_number'] ?? $team->order_number;
        $campPlot = trim((string) ($validated['camp_plot'] ?? '')) ?: null;

        if ($orderNo) {
            $dupOrder = Team::where('event_id', $team->event_id)
                ->where('gender', $team->gender)
                ->where('id', '!=', $team->id)
                ->where('order_number', $orderNo)
                ->exists();
            if ($dupOrder) {
                return ['ok' => false, 'error' => 'Nomor urut #'.$orderNo.' sudah digunakan regu '.$team->gender.' lain.'];
            }
        }

        if ($campPlot) {
            $dupPlot = Team::where('event_id', $team->event_id)
                ->where('id', '!=', $team->id)
                ->where('camp_plot', $campPlot)
                ->exists();
            if ($dupPlot) {
                return ['ok' => false, 'error' => 'Kapling "'.$campPlot.'" sudah dipakai regu lain.'];
            }
        }

        if ($validated['registration_status'] === 'tahap_2_sah' && $actor->role !== 'admin_it') {
            $team->loadMissing(['participants.documents', 'advisor.documents', 'documents', 'kwarcab.documents']);
            $activeInti = $team->participants->where('slot_type', 'inti')->where('stage1_status', '!=', 'diganti_cadangan');
            $allIntiValid = $activeInti->count() > 0 && $activeInti->every(fn (Participant $p) => $p->stage1_status === 'sah' && $p->stage2_status === 'sah_fisik');
            $advisorValid = $team->advisor && $team->advisor->stage1_status === 'sah' && $team->advisor->stage2_status === 'sah_fisik';
            if (! $allIntiValid || ! $advisorValid) {
                return ['ok' => false, 'error' => 'Belum dapat disahkan ke Sah Hari-H sebelum seluruh berkas inti & Bindamping tervalidasi fisik.'];
            }
        }

        $prefix = $team->gender === 'putra' ? 'PA' : 'PI';
        $participantPrefix = $orderNo
            ? 'LT4-'.$prefix.'-'.str_pad((string) $orderNo, 2, '0', STR_PAD_LEFT)
            : $team->participant_number_prefix;

        $simtNumber = trim((string) ($validated['simt_number'] ?? ''))
            ?: ($orderNo ? 'SIMT-2027/'.$prefix.'/'.str_pad((string) $orderNo, 3, '0', STR_PAD_LEFT) : null);
        $simpNumber = trim((string) ($validated['simp_number'] ?? ''))
            ?: ($orderNo ? 'SIMP-2027/'.$prefix.'/'.str_pad((string) $orderNo, 3, '0', STR_PAD_LEFT) : $team->simp_number);

        $team->update([
            'registration_status' => $validated['registration_status'],
            'order_number' => $orderNo,
            'participant_number_prefix' => $participantPrefix,
            'camp_plot' => $campPlot,
            'simt_number' => $simtNumber,
            'simp_number' => $simpNumber,
            'locked_at' => $validated['registration_status'] !== 'draft' ? ($team->locked_at ?? now()) : null,
        ]);

        if ($participantPrefix) {
            foreach ($team->participants as $participant) {
                $participant->update([
                    'participant_number' => $participantPrefix.'-'.str_pad((string) $participant->slot_number, 2, '0', STR_PAD_LEFT),
                ]);
            }
        }

        $displayName = $this->identitasKontingenService->teamDisplayName($team->load('kwarcab'));

        $this->logAktivitasService->catatLog(
            'administrasi_regu',
            $actor->name.' memperbarui administrasi '.$displayName.' (No. Urut: '.($orderNo ?? '-').', Kapling: '.($campPlot ?? '-').').',
            'berhasil',
            Team::class,
            $team->id,
            ['order_number' => $orderNo, 'camp_plot' => $campPlot, 'status' => $validated['registration_status']],
            $actor
        );

        if (in_array($validated['registration_status'], ['tahap_1_sah', 'tahap_2_sah'], true) || $campPlot) {
            $statusLabel = $this->identitasKontingenService->unifiedAdminStatus($validated['registration_status'])['label'];
            $this->notifikasiSistemService->kirimKeKwarcab(
                (int) $team->kwarcab_id,
                'administrasi',
                'Pembaruan Status & Kapling · '.$displayName,
                'Status '.$displayName.': '.$statusLabel.'. No. Urut: '.($orderNo ?? '-').', Kapling: '.($campPlot ?? 'Belum ditetapkan').'.',
                route('kwarcab.pendaftaran.regu', ['gender' => $team->gender], false),
                $actor
            );
        }

        return ['ok' => true, 'display_name' => $displayName];
    }

    /**
     * @param  array<int, int|string>  $documentIds
     */
    public function simpanChecklistPeserta(Participant $participant, string $stage, array $documentIds, User $verifier): void
    {
        DB::transaction(function () use ($participant, $stage, $documentIds, $verifier) {
            $lockedParticipant = Participant::whereKey($participant->id)->lockForUpdate()->firstOrFail();
            abort_if($lockedParticipant->stage1_status === 'diganti_cadangan', 422, 'Peserta telah diganti cadangan.');
            abort_if($stage === 'lapangan' && $lockedParticipant->stage1_status !== 'sah', 422, 'Selesaikan validasi berkas peserta terlebih dahulu.');
            $docs = $lockedParticipant->documents()->whereIn('id', $documentIds)->lockForUpdate()->get();
            abort_if($docs->count() !== count($documentIds), 422, 'Pilihan berkas tidak sesuai peserta.');

            foreach ($docs as $doc) {
                abort_if(empty($doc->file_path), 422, 'Berkas belum diunggah.');
                if ($stage === 'lapangan') {
                    abort_if($doc->stage1_status !== 'valid', 422, 'Validasi berkas harus selesai terlebih dahulu.');
                    abort_if($doc->stage2_status === 'sesuai_fisik', 422, 'Berkas fisik sudah disahkan.');
                    $doc->update([
                        'stage2_status' => 'sesuai_fisik',
                        'stage2_note' => null,
                        'stage2_verified_by' => $verifier->id,
                        'stage2_verified_at' => now(),
                    ]);
                } else {
                    abort_if($doc->stage1_status === 'valid', 422, 'Berkas sudah disahkan.');
                    $doc->update([
                        'stage1_status' => 'valid',
                        'stage1_note' => null,
                        'verified_by' => $verifier->id,
                        'verified_at' => now(),
                    ]);
                }

                $this->logAktivitasService->catatLog(
                    $stage === 'lapangan' ? 'verifikasi_lapangan' : 'verifikasi_dokumen',
                    $verifier->name.' mengesahkan '.$doc->doc_label.' ('.$lockedParticipant->full_name.') pada tahap '.$stage.'.',
                    'berhasil',
                    Document::class,
                    $doc->id,
                    ['stage' => $stage, 'verified_by' => $verifier->name],
                    $verifier
                );
            }

            $lockedParticipant->unsetRelation('documents');
            $this->sinkronisasiStatusService->syncParticipant($lockedParticipant);
            if ($team = $lockedParticipant->team) {
                $this->sinkronisasiStatusService->syncTeam($team);
            }
        });
    }

    public function verifikasiLapanganSemua(Participant $participant, User $verifier): int
    {
        $docs = $participant->documents()
            ->where('stage1_status', 'valid')
            ->where('stage2_status', '!=', 'sesuai_fisik')
            ->get();

        if ($docs->isEmpty()) {
            return 0;
        }

        foreach ($docs as $doc) {
            $doc->update([
                'stage2_status' => 'sesuai_fisik',
                'stage2_verified_by' => $verifier->id,
                'stage2_verified_at' => now(),
            ]);
        }

        $this->sinkronisasiStatusService->syncParticipant($participant);
        if ($team = $participant->team) {
            $this->sinkronisasiStatusService->syncTeam($team);
        }

        $this->logAktivitasService->catatLog(
            'verifikasi_lapangan_massal',
            $verifier->name.' mengesahkan pencocokan fisik '.$docs->count().' berkas milik '.$participant->full_name.' di meja daftar ulang Saree.',
            'berhasil',
            Participant::class,
            $participant->id,
            actor: $verifier
        );

        return $docs->count();
    }

    /**
     * @param  array{kit_receiver_name: string, simp_number?: string|null, kit_items: array<int, string>}  $validated
     */
    public function simpanSerahTerimaKit(Team $team, array $validated, User $actor): string
    {
        $team->update([
            'simp_number' => trim((string) ($validated['simp_number'] ?? '')) ?: $team->simp_number,
            'kit_received_at' => now(),
            'kit_handed_by' => $actor->id,
            'kit_receiver_name' => $validated['kit_receiver_name'],
            'kit_items' => array_values($validated['kit_items']),
        ]);

        $displayName = $this->identitasKontingenService->teamDisplayName($team->load('kwarcab'));
        $this->logAktivitasService->catatLog(
            'serah_terima_kit',
            $actor->name.' menyerahkan Kit Peserta & SIM-P/SIM-T untuk '.$displayName.' kepada '.$validated['kit_receiver_name'].'.',
            'berhasil',
            Team::class,
            $team->id,
            actor: $actor
        );

        return $displayName;
    }
}
