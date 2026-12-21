<?php

namespace App\Services\Administrasi;

use App\Models\Document;
use App\Models\Kwarcab;
use App\Models\Participant;
use App\Models\Team;
use App\Models\TeamAdvisor;
use App\Models\User;
use App\Services\Notifikasi\LogAktivitasService;
use App\Services\Notifikasi\NotifikasiSistemService;

class VerifikasiBerkasService
{
    public function __construct(
        private readonly IdentitasKontingenService $identitasKontingenService,
        private readonly SinkronisasiStatusService $sinkronisasiStatusService,
        private readonly LogAktivitasService $logAktivitasService,
        private readonly NotifikasiSistemService $notifikasiSistemService,
    ) {}

    /**
     * @return array{ok: bool, error?: string, label?: string, kwarcab_id?: int|null, tab?: string, peserta_id?: int|null}
     */
    public function verifikasiPeserta(Participant $participant, string $decision, ?string $note, User $verifier): array
    {
        $participant->update([
            'stage1_status' => $decision,
        ]);

        $label = match ($decision) {
            'sah' => 'Sah Terverifikasi',
            'ditolak' => 'Ditolak',
            'diganti_cadangan' => 'Diganti Cadangan',
            default => $decision,
        };

        $this->logAktivitasService->catatLog(
            'verifikasi_peserta',
            $verifier->name.' menandai peserta '.$participant->full_name.' sebagai '.$label.($note ? ' ('.$note.')' : '').'.',
            $decision === 'ditolak' ? 'error' : 'berhasil',
            Participant::class,
            $participant->id,
            ['decision' => $decision, 'note' => $note],
            $verifier
        );

        $team = $participant->team;
        if ($team) {
            $this->sinkronisasiStatusService->syncTeam($team);

            if ($decision === 'ditolak') {
                $reasonText = $note ? ' Alasan: '.$note : ' Silakan periksa detail berkas peserta atau ganti dengan peserta cadangan.';
                $this->notifikasiSistemService->kirimKeKwarcab(
                    (int) $team->kwarcab_id,
                    'verifikasi',
                    'Peserta Belum Memenuhi Syarat · '.$participant->full_name,
                    $participant->full_name.' ('.$participant->slot_label.') ditandai Ditolak oleh '.$verifier->name.'.'.$reasonText,
                    route('kwarcab.pendaftaran.regu', ['gender' => $team->gender, 'peserta' => $participant->id], false),
                    $verifier
                );
            }
        }

        return [
            'ok' => true,
            'label' => $label,
            'kwarcab_id' => $team?->kwarcab_id,
            'tab' => $team?->gender ?? 'putra',
            'peserta_id' => $participant->id,
        ];
    }

    /**
     * @return array{ok: bool, error?: string, status_text?: string, kwarcab_id?: int|null, tab?: string, peserta_id?: int|null, doc_group?: string|null}
     */
    public function verifikasiDokumen(Document $document, string $stage, string $decision, ?string $note, string $fallbackTab, User $verifier): array
    {
        if (! in_array($stage, ['berkas', 'lapangan'], true)) {
            $stage = 'berkas';
        }

        $isAdmin = $verifier->role === 'admin_it';
        $owner = $document->documentable;

        $ownerName = match (true) {
            $owner instanceof Participant => $owner->full_name,
            $owner instanceof TeamAdvisor => 'Bindamping '.$owner->full_name,
            $owner instanceof Team => 'Regu '.$owner->name,
            $owner instanceof Kwarcab => $this->identitasKontingenService->kwarcabTitle($owner->name),
            default => 'Dokumen',
        };

        $isRejected = false;
        $statusText = '';

        if ($stage === 'lapangan') {
            if ($document->stage1_status !== 'valid') {
                return ['ok' => false, 'error' => 'Selesaikan Validasi Berkas (Valid) terlebih dahulu sebelum Validasi Lapangan.'];
            }

            if ($document->stage2_status === 'sesuai_fisik' && ! $isAdmin) {
                return ['ok' => false, 'error' => 'Validasi lapangan dokumen ini sudah Sah & terkunci. Perubahan hanya melalui Admin IT.'];
            }

            $mappedDecision = match ($decision) {
                'valid', 'sesuai_fisik' => 'sesuai_fisik',
                default => 'tidak_sesuai',
            };

            $document->update([
                'stage2_status' => $mappedDecision,
                'stage2_note' => $note,
                'stage2_verified_by' => $verifier->id,
                'stage2_verified_at' => now(),
            ]);

            $isRejected = $mappedDecision === 'tidak_sesuai';
            $statusText = $isRejected ? 'Tidak Sesuai (Hari-H)' : 'Sesuai Fisik (Hari-H)';

            $this->logAktivitasService->catatLog(
                'verifikasi_lapangan',
                $verifier->name.' menyelesaikan Validasi Lapangan "'.$document->doc_label.'" ('.$ownerName.'): '.$statusText.($note ? ' — Catatan: '.$note : '').'.',
                $isRejected ? 'error' : 'berhasil',
                Document::class,
                $document->id,
                ['stage' => 'lapangan', 'decision' => $mappedDecision, 'verified_by' => $verifier->name],
                $verifier
            );
        } else {
            if ($document->stage1_status === 'valid' && ! $isAdmin) {
                return ['ok' => false, 'error' => 'Dokumen ini sudah dinyatakan Valid dan terkunci. Perubahan keputusan hanya dapat dilakukan oleh Admin IT.'];
            }

            if ($decision === 'valid' && empty($document->file_path)) {
                return ['ok' => false, 'error' => 'Dokumen "'.$document->doc_label.'" belum diunggah oleh Kwarcab sehingga belum dapat disahkan Valid.'];
            }

            $payload = [
                'stage1_status' => $decision,
                'stage1_note' => $note,
                'verified_by' => $verifier->id,
                'verified_at' => now(),
            ];

            if ($decision === 'tolak') {
                $payload['stage2_status'] = 'belum_cek';
                $payload['stage2_note'] = null;
                $payload['stage2_verified_by'] = null;
                $payload['stage2_verified_at'] = null;
            }

            $document->update($payload);

            $isRejected = $decision === 'tolak';
            $statusText = $isRejected ? 'Ditolak' : 'Valid';

            $this->logAktivitasService->catatLog(
                $isRejected ? 'validasi_dokumen_ditolak' : 'verifikasi_dokumen',
                $verifier->name.' menandai Validasi Berkas "'.$document->doc_label.'" ('.$ownerName.') sebagai '.$statusText.($note ? ' — Catatan: '.$note : '').'.',
                $isRejected ? 'error' : 'berhasil',
                Document::class,
                $document->id,
                ['stage' => 'berkas', 'decision' => $decision, 'note' => $note, 'verified_by' => $verifier->name],
                $verifier
            );
        }

        $redirectKwarcabId = null;
        $redirectTab = $fallbackTab;
        $redirectPesertaId = null;
        $redirectDocGroup = null;

        if ($owner instanceof Participant) {
            $this->sinkronisasiStatusService->syncParticipant($owner);
            if ($owner->team) {
                $this->sinkronisasiStatusService->syncTeam($owner->team);
                $redirectKwarcabId = $owner->team->kwarcab_id;
                $redirectTab = $owner->team->gender;
                $redirectPesertaId = $owner->id;
            }
        } elseif ($owner instanceof TeamAdvisor) {
            $this->sinkronisasiStatusService->syncAdvisor($owner);
            if ($owner->team) {
                $this->sinkronisasiStatusService->syncTeam($owner->team);
                $redirectKwarcabId = $owner->team->kwarcab_id;
                $redirectTab = $owner->team->gender;
                $redirectDocGroup = 'bindamping';
            }
        } elseif ($owner instanceof Team) {
            $this->sinkronisasiStatusService->syncTeam($owner);
            $redirectKwarcabId = $owner->kwarcab_id;
            $redirectTab = $owner->gender;
            $redirectDocGroup = 'regu';
        } elseif ($owner instanceof Kwarcab) {
            $redirectKwarcabId = $owner->id;
            $redirectDocGroup = 'kwarcab';
            foreach ($owner->teams as $t) {
                $this->sinkronisasiStatusService->syncTeam($t);
            }
        }

        // Kirim notifikasi langsung ke Dashboard Kwarcab bila berkas gagal/ditolak
        if ($isRejected && $redirectKwarcabId) {
            $stageLabel = $stage === 'lapangan' ? 'Validasi Lapangan Hari-H' : 'Validasi Berkas Online';
            $reasonText = $note ? ' Alasan: '.$note : ' Silakan perbaiki atau unggah ulang berkas terkait.';
            $targetUrl = route('kwarcab.pendaftaran.regu', array_filter([
                'gender' => $redirectTab === 'putri' ? 'putri' : 'putra',
                'peserta' => $redirectPesertaId,
            ]), false);

            $this->notifikasiSistemService->kirimKeKwarcab(
                (int) $redirectKwarcabId,
                'verifikasi',
                'Berkas Ditolak · '.$document->doc_label,
                $stageLabel.' untuk '.$ownerName.' ('.$document->doc_label.') dinyatakan '.$statusText.' oleh '.$verifier->name.'.'.$reasonText,
                $targetUrl,
                $verifier
            );
        }

        return [
            'ok' => true,
            'status_text' => $statusText,
            'kwarcab_id' => $redirectKwarcabId,
            'tab' => $redirectTab,
            'peserta_id' => $redirectPesertaId,
            'doc_group' => $redirectDocGroup,
        ];
    }
}
