<?php

namespace App\Services\Administrasi;

use App\Models\ContingentLeader;
use App\Models\Document;
use App\Models\Participant;
use App\Models\Team;
use App\Models\TeamAdvisor;

class SinkronisasiStatusService
{
    public function __construct(
        private readonly ValidasiSistemService $validasiSistemService,
    ) {}

    public function syncParticipant(Participant $participant): void
    {
        $participant->loadMissing(['documents', 'team.event']);

        if ($participant->stage1_status === 'diganti_cadangan') {
            if ($participant->stage2_status !== 'belum_daftar_ulang') {
                $participant->update(['stage2_status' => 'belum_daftar_ulang']);
            }

            return;
        }

        $event = $participant->team?->event;
        $ageCheck = $event ? $this->validasiSistemService->evaluateAge($participant->birth_date, $event) : ['valid' => true];
        $identityCheck = $event ? $this->validasiSistemService->evaluateIdentity($participant, $event->id) : ['valid' => true];
        $docs = $participant->documents;
        $requiredCount = count(SyaratBerkasService::PARTICIPANT_DOCS);

        $hasStage1Reject = ! $ageCheck['valid']
            || ! $identityCheck['valid']
            || $docs->contains(fn (Document $d) => $d->stage1_status === 'tolak');

        $allStage1Valid = ! $hasStage1Reject
            && $docs->count() >= $requiredCount
            && $docs->every(fn (Document $d) => $d->stage1_status === 'valid');

        $stage1Status = $hasStage1Reject ? 'ditolak' : ($allStage1Valid ? 'sah' : 'menunggu');

        $hasStage2Reject = $docs->contains(fn (Document $d) => $d->stage2_status === 'tidak_sesuai');
        $allStage2Valid = ! $hasStage2Reject
            && $stage1Status === 'sah'
            && $docs->count() >= $requiredCount
            && $docs->every(fn (Document $d) => $d->stage2_status === 'sesuai_fisik');

        $stage2Status = $hasStage2Reject ? 'tidak_sesuai' : ($allStage2Valid ? 'sah_fisik' : 'belum_daftar_ulang');

        $participant->update([
            'stage1_status' => $stage1Status,
            'stage2_status' => $stage2Status,
        ]);
    }

    public function syncAdvisor(TeamAdvisor $advisor): void
    {
        $advisor->loadMissing('documents');
        $docs = $advisor->documents;
        $requiredCount = count(SyaratBerkasService::BINDAMPING_DOCS);

        $hasStage1Reject = $docs->contains(fn (Document $d) => $d->stage1_status === 'tolak');
        $allStage1Valid = ! $hasStage1Reject
            && $docs->count() >= $requiredCount
            && $docs->every(fn (Document $d) => $d->stage1_status === 'valid');

        $stage1Status = $hasStage1Reject ? 'ditolak' : ($allStage1Valid ? 'sah' : 'menunggu');

        $hasStage2Reject = $docs->contains(fn (Document $d) => $d->stage2_status === 'tidak_sesuai');
        $allStage2Valid = ! $hasStage2Reject
            && $stage1Status === 'sah'
            && $docs->count() >= $requiredCount
            && $docs->every(fn (Document $d) => $d->stage2_status === 'sesuai_fisik');

        $stage2Status = $hasStage2Reject ? 'tidak_sesuai' : ($allStage2Valid ? 'sah_fisik' : 'belum_daftar_ulang');

        $advisor->update([
            'stage1_status' => $stage1Status,
            'stage2_status' => $stage2Status,
        ]);
    }

    public function syncPinkoncab(ContingentLeader $leader): void
    {
        $leader->loadMissing('documents');
        $docs = $leader->documents;
        $requiredCount = count(SyaratBerkasService::PINKONCAB_DOCS);

        $hasStage1Reject = $docs->contains(fn (Document $d) => $d->stage1_status === 'tolak');
        $allStage1Valid = ! $hasStage1Reject
            && $docs->count() >= $requiredCount
            && $docs->every(fn (Document $d) => $d->stage1_status === 'valid');

        $stage1Status = $hasStage1Reject ? 'ditolak' : ($allStage1Valid ? 'sah' : 'menunggu');

        $hasStage2Reject = $docs->contains(fn (Document $d) => $d->stage2_status === 'tidak_sesuai');
        $allStage2Valid = ! $hasStage2Reject
            && $stage1Status === 'sah'
            && $docs->count() >= $requiredCount
            && $docs->every(fn (Document $d) => $d->stage2_status === 'sesuai_fisik');

        $stage2Status = $hasStage2Reject ? 'tidak_sesuai' : ($allStage2Valid ? 'sah_fisik' : 'belum_daftar_ulang');

        $leader->update([
            'stage1_status' => $stage1Status,
            'stage2_status' => $stage2Status,
        ]);
    }

    public function syncTeam(Team $team): void
    {
        if ($team->registration_status === 'draft') {
            return;
        }

        $team->loadMissing([
            'kwarcab.documents',
            'documents',
            'advisor.documents',
            'participants.documents',
        ]);

        $allRelevantDocs = collect()
            ->merge($team->kwarcab?->documents ?? [])
            ->merge($team->documents ?? [])
            ->merge($team->advisor?->documents ?? []);

        $activeInti = $team->participants
            ->where('slot_type', 'inti')
            ->where('stage1_status', '!=', 'diganti_cadangan');

        foreach ($activeInti as $p) {
            $allRelevantDocs = $allRelevantDocs->merge($p->documents);
        }

        $hasAnyRejected = $allRelevantDocs->contains(fn (Document $d) => $d->stage1_status === 'tolak' || $d->stage2_status === 'tidak_sesuai')
            || $activeInti->contains(fn (Participant $p) => $p->stage1_status === 'ditolak' || $p->stage2_status === 'tidak_sesuai')
            || ($team->advisor && ($team->advisor->stage1_status === 'ditolak' || $team->advisor->stage2_status === 'tidak_sesuai'));

        if ($hasAnyRejected) {
            $team->update(['registration_status' => 'tahap_1_revisi']);

            return;
        }

        $hasMinimumCore = $activeInti->count() > 0 && $team->advisor !== null;

        $allStage2Complete = $hasMinimumCore
            && $allRelevantDocs->isNotEmpty()
            && $allRelevantDocs->every(fn (Document $d) => $d->stage1_status === 'valid' && $d->stage2_status === 'sesuai_fisik')
            && $activeInti->every(fn (Participant $p) => $p->stage1_status === 'sah' && $p->stage2_status === 'sah_fisik')
            && $team->advisor->stage2_status === 'sah_fisik';

        if ($allStage2Complete) {
            $team->update(['registration_status' => 'tahap_2_sah']);

            return;
        }

        $allStage1Complete = $hasMinimumCore
            && $allRelevantDocs->isNotEmpty()
            && $allRelevantDocs->every(fn (Document $d) => $d->stage1_status === 'valid')
            && $activeInti->every(fn (Participant $p) => $p->stage1_status === 'sah')
            && $team->advisor->stage1_status === 'sah';

        $team->update([
            'registration_status' => $allStage1Complete ? 'tahap_1_sah' : 'terkunci',
        ]);
    }
}
