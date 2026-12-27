<?php

namespace App\Services\Administrasi;

use App\Models\ContingentLeader;
use App\Models\Document;
use App\Models\Kwarcab;
use App\Models\Participant;
use App\Models\Team;
use App\Models\TeamAdvisor;
use App\Models\User;
use App\Services\Notifikasi\LogAktivitasService;
use App\Services\Notifikasi\NotifikasiSistemService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UnggahBerkasService
{
    public function __construct(
        private readonly IdentitasKontingenService $identitasKontingenService,
        private readonly SinkronisasiStatusService $sinkronisasiStatusService,
        private readonly LogAktivitasService $logAktivitasService,
        private readonly NotifikasiSistemService $notifikasiSistemService,
    ) {}

    public function simpanFileDokumen(Document $document, UploadedFile $uploaded, Kwarcab $kwarcab, User $actor): bool
    {
        $dir = 'berkas/kwarcab-'.$kwarcab->code;
        $storedPath = $uploaded->store($dir, 'local');

        if ($document->file_path && ! str_starts_with($document->file_path, 'dokumen/standar/')) {
            foreach (['local', 'public'] as $dName) {
                if (Storage::disk($dName)->exists($document->file_path)) {
                    Storage::disk($dName)->delete($document->file_path);
                }
            }
        }

        $isRevision = ! empty($document->file_path) || $document->stage1_status === 'tolak';

        $document->update([
            'file_path' => $storedPath,
            'original_filename' => $uploaded->getClientOriginalName(),
            'mime_type' => $uploaded->getMimeType(),
            'file_size_bytes' => $uploaded->getSize(),
            'uploaded_by' => $actor->id,
            'uploaded_at' => now(),
            'revision_count' => $isRevision ? ($document->revision_count + 1) : $document->revision_count,
            'stage1_status' => 'menunggu',
            'stage1_note' => $isRevision ? 'Berkas telah diunggah ulang, menunggu cek Kwarda.' : null,
            'verified_by' => null,
            'verified_at' => null,
            'stage2_status' => 'belum_cek',
            'stage2_note' => null,
            'stage2_verified_by' => null,
            'stage2_verified_at' => null,
        ]);

        return $isRevision;
    }

    public function unggah(Document $document, UploadedFile $uploaded, Kwarcab $kwarcab, ?Team $ownerTeam, mixed $owner, ?string $fallbackTab, User $actor): void
    {
        $isRevision = $this->simpanFileDokumen($document, $uploaded, $kwarcab, $actor);

        if ($owner instanceof Participant) {
            if ($document->doc_type === 'pas_foto' && str_starts_with((string) $uploaded->getMimeType(), 'image/')) {
                $owner->update(['photo_path' => $document->file_path]);
            }
            $this->sinkronisasiStatusService->syncParticipant($owner);
        } elseif ($owner instanceof TeamAdvisor) {
            $this->sinkronisasiStatusService->syncAdvisor($owner);
        } elseif ($owner instanceof ContingentLeader) {
            $this->sinkronisasiStatusService->syncPinkoncab($owner);
        }

        if ($ownerTeam) {
            $this->sinkronisasiStatusService->syncTeam($ownerTeam);
        } else {
            foreach ($kwarcab->teams as $t) {
                $this->sinkronisasiStatusService->syncTeam($t);
            }
        }

        $kwTitle = $this->identitasKontingenService->kwarcabTitle($kwarcab->name);
        $msg = $kwTitle.($isRevision ? ' mengunggah ulang ' : ' mengunggah ').'"'.$document->doc_label.'".';

        $this->logAktivitasService->catatLog(
            $isRevision ? 'kwarcab_reupload_dokumen' : 'kwarcab_unggah_dokumen',
            $msg,
            'berhasil',
            Document::class,
            $document->id,
            actor: $actor
        );

        $this->notifikasiSistemService->kirimKeKwarda(
            'administrasi',
            ($isRevision ? 'Unggah Ulang Berkas · ' : 'Berkas Baru Diunggah · ').$kwTitle,
            $msg,
            route('panitia.administrasi.kwarcab', array_filter([
                'kwarcab' => $kwarcab->id,
                'tab' => $ownerTeam?->gender ?? ($fallbackTab ?: 'putra'),
                'peserta' => $owner instanceof Participant ? $owner->id : null,
            ]), false),
            $actor
        );
    }

    /**
     * @param  array<int|string, UploadedFile>  $files
     */
    public function unggahBatchPeserta(Participant $participant, Team $team, Kwarcab $kwarcab, array $files, bool $teamEditable, User $actor): int
    {
        $participant->load('documents');
        $docsById = $participant->documents->keyBy('id');
        $savedCount = 0;

        foreach ($files as $docId => $uploaded) {
            $doc = $docsById->get((int) $docId);
            if (! $doc) {
                continue;
            }

            $isRejected = $doc->stage1_status === 'tolak';
            if ($doc->stage1_status === 'valid' || (! $teamEditable && ! $isRejected)) {
                continue;
            }

            $this->simpanFileDokumen($doc, $uploaded, $kwarcab, $actor);

            if ($doc->doc_type === 'pas_foto' && str_starts_with((string) $uploaded->getMimeType(), 'image/')) {
                $participant->update(['photo_path' => $doc->file_path]);
            }

            $savedCount++;
        }

        if ($savedCount === 0) {
            return 0;
        }

        $this->sinkronisasiStatusService->syncParticipant($participant);
        $this->sinkronisasiStatusService->syncTeam($team);

        $kwTitle = $this->identitasKontingenService->kwarcabTitle($kwarcab->name);
        $msg = $kwTitle.' menyimpan '.$savedCount.' berkas siswa '.$participant->full_name.' ('.$participant->slot_label.').';

        $this->logAktivitasService->catatLog(
            'kwarcab_unggah_batch_peserta',
            $msg,
            'berhasil',
            Participant::class,
            $participant->id,
            actor: $actor
        );

        $this->notifikasiSistemService->kirimKeKwarda(
            'administrasi',
            'Berkas Siswa Diperbarui · '.$kwTitle,
            $msg,
            route('panitia.administrasi.kwarcab', [
                'kwarcab' => $kwarcab->id,
                'tab' => $team->gender,
                'peserta' => $participant->id,
            ], false),
            $actor
        );

        return $savedCount;
    }

    /**
     * @param  array<int|string, UploadedFile>  $files
     */
    public function unggahBatchRegu(Team $team, Kwarcab $kwarcab, array $files, bool $teamEditable, User $actor): int
    {
        $team->load('documents');
        $docsById = $team->documents->keyBy('id');
        $savedCount = 0;

        foreach ($files as $docId => $uploaded) {
            $doc = $docsById->get((int) $docId);
            if (! $doc) {
                continue;
            }

            $isRejected = $doc->stage1_status === 'tolak';
            if ($doc->stage1_status === 'valid' || (! $teamEditable && ! $isRejected)) {
                continue;
            }

            $this->simpanFileDokumen($doc, $uploaded, $kwarcab, $actor);
            $savedCount++;
        }

        if ($savedCount === 0) {
            return 0;
        }

        $this->sinkronisasiStatusService->syncTeam($team);

        $kwTitle = $this->identitasKontingenService->kwarcabTitle($kwarcab->name);
        $genderLabel = $team->gender === 'putra' ? 'Putra' : 'Putri';
        $msg = $kwTitle.' mengunggah '.$savedCount.' dokumen sekolah Regu '.$genderLabel.'.';

        $this->logAktivitasService->catatLog(
            'kwarcab_unggah_batch_regu',
            $msg,
            'berhasil',
            Team::class,
            $team->id,
            actor: $actor
        );

        $this->notifikasiSistemService->kirimKeKwarda(
            'administrasi',
            'Dokumen Sekolah Diperbarui · '.$kwTitle,
            $msg,
            route('panitia.administrasi.kwarcab', [
                'kwarcab' => $kwarcab->id,
                'tab' => $team->gender,
                'dokumen' => 'regu',
            ], false),
            $actor
        );

        return $savedCount;
    }

    /**
     * @param  array<int|string, UploadedFile>  $files
     */
    public function unggahBatchKwarcab(Kwarcab $kwarcab, array $files, bool $editable, User $actor): int
    {
        $kwarcab->load(['documents', 'teams']);
        $docsById = $kwarcab->documents->keyBy('id');
        $savedCount = 0;

        foreach ($files as $docId => $uploaded) {
            $doc = $docsById->get((int) $docId);
            if (! $doc) {
                continue;
            }

            $isRejected = $doc->stage1_status === 'tolak';
            if ($doc->stage1_status === 'valid' || (! $editable && ! $isRejected)) {
                continue;
            }

            $this->simpanFileDokumen($doc, $uploaded, $kwarcab, $actor);
            $savedCount++;
        }

        if ($savedCount === 0) {
            return 0;
        }

        foreach ($kwarcab->teams as $team) {
            $this->sinkronisasiStatusService->syncTeam($team);
        }

        $kwTitle = $this->identitasKontingenService->kwarcabTitle($kwarcab->name);
        $msg = $kwTitle.' mengunggah '.$savedCount.' dokumen wajib Kwarcab.';

        $this->logAktivitasService->catatLog(
            'kwarcab_unggah_batch_kwarcab',
            $msg,
            'berhasil',
            Kwarcab::class,
            $kwarcab->id,
            actor: $actor
        );

        $this->notifikasiSistemService->kirimKeKwarda(
            'administrasi',
            'Dokumen Kwarcab Diperbarui · '.$kwTitle,
            $msg,
            route('panitia.administrasi.kwarcab', [
                'kwarcab' => $kwarcab->id,
                'tab' => 'putra',
                'dokumen' => 'kwarcab',
            ], false),
            $actor
        );

        return $savedCount;
    }

    /**
     * @param  array<int|string, UploadedFile>  $files
     */
    public function unggahBatchBindamping(TeamAdvisor $advisor, Team $team, Kwarcab $kwarcab, array $files, bool $teamEditable, User $actor): int
    {
        $advisor->load('documents');
        $docsById = $advisor->documents->keyBy('id');
        $savedCount = 0;

        foreach ($files as $docId => $uploaded) {
            $doc = $docsById->get((int) $docId);
            if (! $doc) {
                continue;
            }

            $isRejected = $doc->stage1_status === 'tolak';
            if ($doc->stage1_status === 'valid' || (! $teamEditable && ! $isRejected)) {
                continue;
            }

            $this->simpanFileDokumen($doc, $uploaded, $kwarcab, $actor);
            $savedCount++;
        }

        if ($savedCount === 0) {
            return 0;
        }

        $this->sinkronisasiStatusService->syncAdvisor($advisor);
        $this->sinkronisasiStatusService->syncTeam($team);

        $kwTitle = $this->identitasKontingenService->kwarcabTitle($kwarcab->name);
        $genderLabel = $team->gender === 'putra' ? 'Putra' : 'Putri';
        $msg = $kwTitle.' mengunggah '.$savedCount.' dokumen Bindamping '.$genderLabel.' ('.$advisor->full_name.').';

        $this->logAktivitasService->catatLog(
            'kwarcab_unggah_batch_bindamping',
            $msg,
            'berhasil',
            TeamAdvisor::class,
            $advisor->id,
            actor: $actor
        );

        $this->notifikasiSistemService->kirimKeKwarda(
            'administrasi',
            'Dokumen Bindamping Diperbarui · '.$kwTitle,
            $msg,
            route('panitia.administrasi.kwarcab', [
                'kwarcab' => $kwarcab->id,
                'tab' => $team->gender,
                'dokumen' => 'bindamping',
            ], false),
            $actor
        );

        return $savedCount;
    }

    /**
     * @param  array<int|string, UploadedFile>  $files
     */
    public function unggahBatchPinkoncab(ContingentLeader $leader, ?Team $team, Kwarcab $kwarcab, string $gender, array $files, bool $editable, User $actor): int
    {
        $leader->load('documents');
        $docsById = $leader->documents->keyBy('id');
        $savedCount = 0;

        foreach ($files as $docId => $uploaded) {
            $doc = $docsById->get((int) $docId);
            if (! $doc) {
                continue;
            }

            $isRejected = $doc->stage1_status === 'tolak';
            if ($doc->stage1_status === 'valid' || (! $editable && ! $isRejected)) {
                continue;
            }

            $this->simpanFileDokumen($doc, $uploaded, $kwarcab, $actor);
            $savedCount++;
        }

        if ($savedCount === 0) {
            return 0;
        }

        $this->sinkronisasiStatusService->syncPinkoncab($leader);
        if ($team) {
            $this->sinkronisasiStatusService->syncTeam($team);
        }

        $kwTitle = $this->identitasKontingenService->kwarcabTitle($kwarcab->name);
        $genderLabel = $gender === 'putra' ? 'Putra' : 'Putri';
        $msg = $kwTitle.' mengunggah '.$savedCount.' dokumen Pinkoncab '.$genderLabel.' ('.$leader->full_name.').';

        $this->logAktivitasService->catatLog(
            'kwarcab_unggah_batch_pinkoncab',
            $msg,
            'berhasil',
            ContingentLeader::class,
            $leader->id,
            actor: $actor
        );

        $this->notifikasiSistemService->kirimKeKwarda(
            'administrasi',
            'Dokumen Pinkoncab Diperbarui · '.$kwTitle,
            $msg,
            route('panitia.administrasi.kwarcab', [
                'kwarcab' => $kwarcab->id,
                'tab' => $gender,
                'dokumen' => 'pinkoncab',
            ], false),
            $actor
        );

        return $savedCount;
    }
}
