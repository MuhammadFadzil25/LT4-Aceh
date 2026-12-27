<?php

namespace App\Services\Administrasi;

use App\Models\ContingentLeader;
use App\Models\Document;
use App\Models\Event;
use App\Models\Kwarcab;
use App\Models\Participant;
use App\Models\Team;
use App\Models\TeamAdvisor;
use App\Models\User;
use App\Services\Notifikasi\LogAktivitasService;
use App\Services\Notifikasi\NotifikasiSistemService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class PendaftaranReguService
{
    public function __construct(
        private readonly SyaratBerkasService $syaratBerkasService,
        private readonly IdentitasKontingenService $identitasKontingenService,
        private readonly ValidasiSistemService $validasiSistemService,
        private readonly JadwalPendaftaranService $jadwalPendaftaranService,
        private readonly SinkronisasiStatusService $sinkronisasiStatusService,
        private readonly LogAktivitasService $logAktivitasService,
        private readonly NotifikasiSistemService $notifikasiSistemService,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function muatKonteksKwarcab(User $user, Event $event): array
    {
        $kwarcab = $this->identitasKontingenService->resolveKwarcabForUser($user);
        $cleanName = $this->identitasKontingenService->cleanRegionName($kwarcab->name);
        $kwarcabTitle = 'Kwarcab '.$cleanName;
        $window = $this->jadwalPendaftaranService->registrationWindowState($event);

        $this->syaratBerkasService->ensureDocumentsForKwarcab($kwarcab);
        $kwarcab->load(['documents.verifier', 'documents.stage2Verifier']);

        $teams = Team::with([
            'kwarcab.documents.verifier',
            'kwarcab.documents.stage2Verifier',
            'documents.verifier',
            'documents.stage2Verifier',
            'advisor.documents.verifier',
            'advisor.documents.stage2Verifier',
            'participants.documents.verifier',
            'participants.documents.stage2Verifier',
            'appeals.participant',
            'appeals.reviewer',
        ])
            ->where('event_id', $event->id)
            ->where('kwarcab_id', $kwarcab->id)
            ->get()
            ->keyBy('gender');

        $kontingenDocs = $kwarcab->documents->map(fn (Document $d) => $this->mapDocPayload($d))->values()->all();

        $pinkoncabs = ContingentLeader::with(['documents.verifier', 'documents.stage2Verifier'])
            ->where('event_id', $event->id)
            ->where('kwarcab_id', $kwarcab->id)
            ->get()
            ->keyBy('gender');

        $pinkoncabData = [
            'putra' => $this->formatPinkoncabData($pinkoncabs->get('putra'), 'putra'),
            'putri' => $this->formatPinkoncabData($pinkoncabs->get('putri'), 'putri'),
        ];

        return compact('user', 'event', 'kwarcab', 'cleanName', 'kwarcabTitle', 'window', 'teams', 'kontingenDocs', 'pinkoncabs', 'pinkoncabData');
    }

    /**
     * @return array<string, mixed>
     */
    public function formatPinkoncabData(?ContingentLeader $leader, string $gender): array
    {
        $docs = [];
        if ($leader) {
            $this->syaratBerkasService->ensureDocumentsForPinkoncab($leader);
            $leader->load(['documents.verifier', 'documents.stage2Verifier']);
            $docs = $leader->documents->map(fn (Document $d) => $this->mapDocPayload($d))->values()->all();
        }

        $total = count(SyaratBerkasService::PINKONCAB_DOCS);
        $uploaded = collect($docs)->filter(fn ($d) => ! empty($d['file_path']))->count();
        $valid = collect($docs)->where('status', 'valid')->count();
        $rejected = collect($docs)->where('status', 'tolak')->count();
        $checked = collect($docs)->whereIn('status', ['valid', 'tolak'])->count();
        $bioSaved = $leader !== null
            && filled($leader->full_name)
            && filled($leader->nta_number)
            && filled($leader->phone)
            && (bool) preg_match('/^\d{13}$/', (string) $leader->bpjs_number);

        return [
            'model' => $leader,
            'gender' => $gender,
            'gender_label' => $gender === 'putra' ? 'Putra' : 'Putri',
            'photo_url' => $this->identitasKontingenService->pinkoncabPhotoUrl($leader, $gender),
            'bio_saved' => $bioSaved,
            'docs' => $docs,
            'summary' => [
                'total' => $total,
                'uploaded' => $uploaded,
                'valid' => $valid,
                'rejected' => $rejected,
                'checked' => $checked,
            ],
            'complete' => $bioSaved && $uploaded >= $total && $rejected === 0,
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $kontingenDocs
     * @param  array<string, mixed>|null  $putraData
     * @param  array<string, mixed>|null  $putriData
     * @param  array<string, array<string, mixed>>  $pinkoncabData
     * @return array<int, array<string, mixed>>
     */
    public function buildFiveStepOverview(
        Kwarcab $kwarcab,
        Event $event,
        array $kontingenDocs,
        ?array $putraData,
        ?array $putriData,
        array $pinkoncabData,
    ): array {
        $kwDocsTotal = count(SyaratBerkasService::KONTINGEN_DOCS);
        $kwDocsUploaded = collect($kontingenDocs)->filter(fn ($d) => ! empty($d['file_path']))->count();
        $kwBioOk = filled($kwarcab->name) && filled($kwarcab->contact_person) && filled($kwarcab->contact_phone);
        $kwDone = $kwBioOk && $kwDocsUploaded >= $kwDocsTotal;
        $kwPct = (int) round((($kwBioOk ? 1 : 0) + ($kwDocsUploaded / max(1, $kwDocsTotal))) / 2 * 100);

        $bindTotal = count(SyaratBerkasService::BINDAMPING_DOCS) * 2;
        $bindPutraUploaded = (int) ($putraData['advisor_summary']['uploaded'] ?? 0);
        $bindPutriUploaded = (int) ($putriData['advisor_summary']['uploaded'] ?? 0);
        $bindPutraBio = filled($putraData['advisor']?->full_name ?? null);
        $bindPutriBio = filled($putriData['advisor']?->full_name ?? null);
        $bindBioCount = ($bindPutraBio ? 1 : 0) + ($bindPutriBio ? 1 : 0);
        $bindDocsUploaded = $bindPutraUploaded + $bindPutriUploaded;
        $bindDone = $bindBioCount === 2 && $bindDocsUploaded >= $bindTotal;
        $bindPct = (int) round((($bindBioCount / 2) * 0.4 + ($bindDocsUploaded / max(1, $bindTotal)) * 0.6) * 100);

        $pinkTotal = count(SyaratBerkasService::PINKONCAB_DOCS) * 2;
        $pinkPutra = $pinkoncabData['putra'] ?? ['bio_saved' => false, 'summary' => ['uploaded' => 0]];
        $pinkPutri = $pinkoncabData['putri'] ?? ['bio_saved' => false, 'summary' => ['uploaded' => 0]];
        $pinkBioCount = (! empty($pinkPutra['bio_saved']) ? 1 : 0) + (! empty($pinkPutri['bio_saved']) ? 1 : 0);
        $pinkDocsUploaded = (int) ($pinkPutra['summary']['uploaded'] ?? 0) + (int) ($pinkPutri['summary']['uploaded'] ?? 0);
        $pinkDone = $pinkBioCount === 2 && $pinkDocsUploaded >= $pinkTotal;
        $pinkPct = (int) round((($pinkBioCount / 2) * 0.4 + ($pinkDocsUploaded / max(1, $pinkTotal)) * 0.6) * 100);

        $buildReguCard = static function (string $num, string $gender, string $title, ?array $data): array {
            $team = $data['model'] ?? null;
            $sp = $data['step_progress'] ?? [];
            $intiFilled = (int) ($sp['inti_filled'] ?? 0);
            $cadanganFilled = (int) ($sp['cadangan_filled'] ?? 0);
            $reguDocsUploaded = (int) ($data['regu_docs_summary']['uploaded'] ?? 0);
            $reguDocsTotal = (int) ($data['regu_docs_summary']['total'] ?? count(SyaratBerkasService::REGU_DOCS));
            $schoolOk = filled($team?->school_name) && filled($team?->school_gudep_number);
            $submitted = $team && $team->registration_status !== 'draft';
            $totalPart = (int) ($data['participants_count'] ?? 0);
            $uploaded = (int) ($data['uploaded_docs'] ?? 0);
            $expected = (int) ($data['total_docs'] ?? 0);
            $pct = $submitted ? 100 : (int) round((($schoolOk ? 1 : 0) * 15) + (($reguDocsUploaded / max(1, $reguDocsTotal)) * 15) + (min(6, $intiFilled) / 6 * 35) + (($data['step_progress']['inti_complete'] ?? 0) / 6 * 35));

            $status = $submitted ? 'selesai' : ($schoolOk || $totalPart > 0 || $reguDocsUploaded > 0 ? 'proses' : 'kosong');
            $statusLabel = match ($team?->registration_status) {
                'tahap_2_sah' => 'Lolos Lapangan',
                'tahap_1_sah' => 'Lolos Administrasi',
                'terkunci', 'tahap_1_revisi' => 'Sudah Submit',
                default => $status === 'proses' ? 'Sedang Dilengkapi' : 'Belum Diisi',
            };

            return [
                'step' => $num,
                'title' => $title,
                'subtitle' => $schoolOk ? ($team->school_name.($team->name ? ' · '.$team->name : '')) : 'Isi asal sekolah & gugusdepan terlebih dahulu',
                'detail' => $totalPart.'/8 siswa ('.$intiFilled.'/6 inti, '.$cadanganFilled.'/2 cad.) · '.$reguDocsUploaded.'/'.$reguDocsTotal.' berkas sekolah',
                'meta' => $uploaded.'/'.$expected.' total berkas terunggah',
                'percent' => min(100, $pct),
                'status' => $status,
                'status_label' => $statusLabel,
                'url' => route('kwarcab.pendaftaran.regu', $gender),
                'cta' => $submitted ? 'Lihat Regu' : 'Kelola Regu',
                'sah_count' => (int) ($data['students_sah_count'] ?? 0),
                'issue_count' => (int) ($data['students_issue_count'] ?? 0),
            ];
        };

        return [
            [
                'step' => '01',
                'title' => 'Data Kwarcab',
                'subtitle' => $kwBioOk ? ($kwarcab->contact_person.' · '.$kwarcab->contact_phone) : 'Identitas & kontak Kwarcab',
                'detail' => $kwDocsUploaded.'/'.$kwDocsTotal.' dokumen Kwarcab terunggah',
                'meta' => $kwBioOk ? 'Identitas tersimpan' : 'Identitas belum lengkap',
                'percent' => min(100, $kwPct),
                'status' => $kwDone ? 'selesai' : ($kwBioOk || $kwDocsUploaded > 0 ? 'proses' : 'kosong'),
                'status_label' => $kwDone ? 'Selesai' : ($kwBioOk || $kwDocsUploaded > 0 ? 'Sedang Dilengkapi' : 'Belum Diisi'),
                'url' => route('kwarcab.data.index'),
                'cta' => $kwDone ? 'Lihat Data' : 'Lengkapi Data',
                'sah_count' => 0,
                'issue_count' => collect($kontingenDocs)->where('status', 'tolak')->count(),
            ],
            [
                'step' => '02',
                'title' => 'Data Bindamping',
                'subtitle' => 'Pembina Pendamping Putra & Putri',
                'detail' => $bindBioCount.'/2 biodata · '.$bindDocsUploaded.'/'.$bindTotal.' berkas terunggah',
                'meta' => 'Putra: '.$bindPutraUploaded.'/4 · Putri: '.$bindPutriUploaded.'/4',
                'percent' => min(100, $bindPct),
                'status' => $bindDone ? 'selesai' : ($bindBioCount > 0 || $bindDocsUploaded > 0 ? 'proses' : 'kosong'),
                'status_label' => $bindDone ? 'Selesai' : ($bindBioCount > 0 || $bindDocsUploaded > 0 ? 'Sedang Dilengkapi' : 'Belum Diisi'),
                'url' => route('kwarcab.bindamping.index'),
                'cta' => $bindDone ? 'Lihat Bindamping' : 'Isi Bindamping',
                'sah_count' => 0,
                'issue_count' => (int) ($putraData['advisor_summary']['rejected'] ?? 0) + (int) ($putriData['advisor_summary']['rejected'] ?? 0),
            ],
            [
                'step' => '03',
                'title' => 'Data Pinkoncab',
                'subtitle' => 'Pimpinan Kontingen Putra & Putri',
                'detail' => $pinkBioCount.'/2 biodata · '.$pinkDocsUploaded.'/'.$pinkTotal.' berkas terunggah',
                'meta' => 'Putra: '.($pinkPutra['summary']['uploaded'] ?? 0).'/3 · Putri: '.($pinkPutri['summary']['uploaded'] ?? 0).'/3',
                'percent' => min(100, $pinkPct),
                'status' => $pinkDone ? 'selesai' : ($pinkBioCount > 0 || $pinkDocsUploaded > 0 ? 'proses' : 'kosong'),
                'status_label' => $pinkDone ? 'Selesai' : ($pinkBioCount > 0 || $pinkDocsUploaded > 0 ? 'Sedang Dilengkapi' : 'Belum Diisi'),
                'url' => route('kwarcab.pinkoncab.index'),
                'cta' => $pinkDone ? 'Lihat Pinkoncab' : 'Isi Pinkoncab',
                'sah_count' => 0,
                'issue_count' => (int) ($pinkPutra['summary']['rejected'] ?? 0) + (int) ($pinkPutri['summary']['rejected'] ?? 0),
            ],
            $buildReguCard('04', 'putra', 'Regu Putra', $putraData),
            $buildReguCard('05', 'putri', 'Regu Putri', $putriData),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function mapDocPayload(Document $d): array
    {
        return [
            'id' => $d->id,
            'doc_type' => $d->doc_type,
            'doc_label' => $d->doc_label,
            'file_path' => $d->file_path,
            'original_filename' => $d->original_filename,
            'file_info' => $this->validasiSistemService->evaluateDocumentFile($d),
            'status' => $d->stage1_status,
            'note' => $d->stage1_note,
            'stage2_status' => $d->stage2_status,
            'stage2_note' => $d->stage2_note,
            'verifier_name' => $d->verifier?->name,
            'verified_at_label' => $d->verified_at ? $d->verified_at->timezone('Asia/Jakarta')->translatedFormat('d M Y · H:i').' WIB' : null,
            'stage2_verifier_name' => $d->stage2Verifier?->name,
            'stage2_verified_at_label' => $d->stage2_verified_at ? $d->stage2_verified_at->timezone('Asia/Jakarta')->translatedFormat('d M Y · H:i').' WIB' : null,
            'view_url' => route('dokumen.lihat', $d),
            'download_url' => route('dokumen.unduh', $d),
        ];
    }

    /**
     * @return array{ready: bool, missing: array<int, string>, steps: array<string, mixed>}
     */
    public function evaluateTeamReadiness(Team $team, Event $event): array
    {
        $team->loadMissing(['kwarcab.documents', 'documents', 'advisor.documents', 'participants.documents']);

        $steps = [
            'kwarcab' => ['label' => 'Data Kwarcab', 'missing' => [], 'url' => route('kwarcab.data.index')],
            'sekolah' => ['label' => 'Data Sekolah dan Regu', 'missing' => [], 'url' => route('kwarcab.pendaftaran.regu', $team->gender)],
            'dokumen_sekolah' => ['label' => 'Dokumen Sekolah', 'missing' => [], 'url' => route('kwarcab.pendaftaran.regu', $team->gender)],
            'bindamping' => ['label' => 'Data Bindamping', 'missing' => [], 'url' => route('kwarcab.bindamping.index', ['tab' => $team->gender])],
            'dokumen_bindamping' => ['label' => 'Dokumen Bindamping', 'missing' => [], 'url' => route('kwarcab.bindamping.index', ['tab' => $team->gender])],
            'pinkoncab' => ['label' => 'Data & Dokumen Pinkoncab', 'missing' => [], 'url' => route('kwarcab.pinkoncab.index', ['tab' => $team->gender])],
            'siswa' => ['label' => 'Data Siswa (6 Inti)', 'missing' => [], 'url' => route('kwarcab.pendaftaran.regu', $team->gender)],
            'dokumen_siswa' => ['label' => 'Dokumen Siswa', 'missing' => [], 'url' => route('kwarcab.pendaftaran.regu', $team->gender)],
        ];

        $missingDocuments = static function ($documents, array $required): array {
            $uploaded = collect($documents)->filter(fn (Document $doc) => filled($doc->file_path) && $doc->stage1_status !== 'tolak')->pluck('doc_type');

            return array_values(array_diff_key($required, array_flip($uploaded->all())));
        };

        if (! $team->kwarcab || blank($team->kwarcab->name) || blank($team->kwarcab->contact_person) || blank($team->kwarcab->contact_phone)) {
            $steps['kwarcab']['missing'][] = 'Lengkapi identitas dan kontak penanggung jawab Kwarcab.';
        }
        foreach ($missingDocuments($team->kwarcab?->documents ?? [], SyaratBerkasService::KONTINGEN_DOCS) as $label) {
            $steps['kwarcab']['missing'][] = 'Unggah '.$label.'.';
        }
        if (blank($team->school_name) || blank($team->school_gudep_number)) {
            $steps['sekolah']['missing'][] = 'Isi asal sekolah dan nomor gugusdepan.';
        }
        foreach ($missingDocuments($team->documents, SyaratBerkasService::REGU_DOCS) as $label) {
            $steps['dokumen_sekolah']['missing'][] = 'Unggah '.$label.'.';
        }
        $advisor = $team->advisor;
        if (! $advisor || blank($advisor->full_name) || blank($advisor->nta_number) || blank($advisor->phone)
            || blank($advisor->qualification) || ! preg_match('/^\d{13}$/', (string) $advisor->bpjs_number)) {
            $steps['bindamping']['missing'][] = 'Lengkapi nama, NTA, kontak, kualifikasi, dan BPJS Bindamping.';
        }
        foreach ($missingDocuments($advisor?->documents ?? [], SyaratBerkasService::BINDAMPING_DOCS) as $label) {
            $steps['dokumen_bindamping']['missing'][] = 'Unggah '.$label.'.';
        }

        $pinkoncab = ContingentLeader::with('documents')
            ->where('event_id', $event->id)
            ->where('kwarcab_id', $team->kwarcab_id)
            ->where('gender', $team->gender)
            ->first();
        if (! $pinkoncab || blank($pinkoncab->full_name) || blank($pinkoncab->nta_number) || blank($pinkoncab->phone)
            || ! preg_match('/^\d{13}$/', (string) $pinkoncab->bpjs_number)) {
            $steps['pinkoncab']['missing'][] = 'Lengkapi nama, NTA, kontak, dan BPJS Pinkoncab '.ucfirst($team->gender).'.';
        }
        foreach ($missingDocuments($pinkoncab?->documents ?? [], SyaratBerkasService::PINKONCAB_DOCS) as $label) {
            $steps['pinkoncab']['missing'][] = 'Unggah '.$label.'.';
        }

        $participants = $team->participants->where('stage1_status', '!=', 'diganti_cadangan');
        $coreSlots = $participants->where('slot_type', 'inti')->pluck('slot_number')->map(fn ($slot) => (int) $slot)->all();
        foreach (range(1, 6) as $slot) {
            if (! in_array($slot, $coreSlots, true)) {
                $steps['siswa']['missing'][] = 'Isi biodata '.($slot === 1 ? 'PINRU' : 'peserta inti '.$slot).'.';
            }
        }
        foreach ($participants as $participant) {
            $name = $participant->full_name ?: 'Slot '.$participant->slot_number;
            if (blank($participant->full_name) || ! $participant->birth_date) {
                $steps['siswa']['missing'][] = $name.': lengkapi nama dan tanggal lahir.';
            } else {
                $age = $this->validasiSistemService->evaluateAge($participant->birth_date, $event);
                if (! $age['valid']) {
                    $steps['siswa']['missing'][] = $name.': '.$age['label'];
                }
            }
            $identity = $this->validasiSistemService->evaluateIdentity($participant, $event->id);
            if (! $identity['valid']) {
                $steps['siswa']['missing'][] = $name.': '.$identity['summary'];
            }
            foreach ($missingDocuments($participant->documents, SyaratBerkasService::PARTICIPANT_DOCS) as $label) {
                $steps['dokumen_siswa']['missing'][] = $name.': unggah '.$label.'.';
            }
        }

        $missing = [];
        foreach ($steps as &$step) {
            $step['complete'] = empty($step['missing']);
            foreach ($step['missing'] as $message) {
                $missing[] = $step['label'].' · '.$message;
            }
        }
        unset($step);

        $window = $this->jadwalPendaftaranService->registrationWindowState($event);
        if (! $window['open']) {
            $missing[] = 'Jadwal pendaftaran sedang ditutup ('.$window['period_label'].').';
        }

        return ['ready' => empty($missing), 'missing' => $missing, 'steps' => $steps];
    }

    /**
     * @return array<string, mixed>
     */
    public function evaluateStepProgress(Team $team, Event $event): array
    {
        $team->loadMissing([
            'kwarcab.documents',
            'documents',
            'advisor.documents',
            'participants.documents',
        ]);

        $step1SchoolSaved = ! empty(trim((string) $team->school_name)) && ! empty(trim((string) $team->school_gudep_number));
        $kontingenTotal = count(SyaratBerkasService::KONTINGEN_DOCS);
        $kontingenDocs = $team->kwarcab?->documents ?? collect();
        $kontingenUploaded = $kontingenDocs->filter(fn (Document $d) => ! empty($d->file_path))->count();

        $reguTotal = count(SyaratBerkasService::REGU_DOCS);
        $reguDocs = $team->documents;
        $reguUploaded = $reguDocs->filter(fn (Document $d) => ! empty($d->file_path))->count();

        $missingStep1 = [];
        if (! $step1SchoolSaved) {
            $missingStep1[] = 'Simpan Asal Sekolah dan Nomor Gugusdepan terlebih dahulu.';
        }
        if ($kontingenDocs->count() < $kontingenTotal || $kontingenUploaded < $kontingenTotal) {
            $missingStep1[] = 'Lengkapi 2 Dokumen Pendukung Kwarcab ('.$kontingenUploaded.'/'.$kontingenTotal.').';
        }
        if ($reguDocs->count() < $reguTotal || $reguUploaded < $reguTotal) {
            $missingStep1[] = 'Lengkapi 2 Dokumen Sekolah / Regu ('.$reguUploaded.'/'.$reguTotal.').';
        }
        $step1Done = empty($missingStep1);

        $step2AdvisorSaved = $team->advisor !== null && ! empty(trim((string) $team->advisor->full_name));
        $advisorTotal = count(SyaratBerkasService::BINDAMPING_DOCS);
        $advisorDocs = $team->advisor?->documents ?? collect();
        $advisorUploaded = $advisorDocs->filter(fn (Document $d) => ! empty($d->file_path))->count();

        $missingStep2 = [];
        if (! $step2AdvisorSaved) {
            $missingStep2[] = 'Simpan biodata Pembina Pendamping terlebih dahulu.';
        }
        if ($advisorDocs->count() < $advisorTotal || $advisorUploaded < $advisorTotal) {
            $missingStep2[] = 'Lengkapi 4 berkas Pembina Pendamping ('.$advisorUploaded.'/'.$advisorTotal.').';
        }
        $step2Done = empty($missingStep2);

        $activeParticipants = $team->participants->where('stage1_status', '!=', 'diganti_cadangan');
        $intiParticipants = $activeParticipants->where('slot_type', 'inti');
        $cadanganFilled = $activeParticipants->where('slot_type', 'cadangan')->count();
        $intiFilled = $intiParticipants->count();
        $requiredStudentDocs = count(SyaratBerkasService::PARTICIPANT_DOCS);

        $intiComplete = 0;
        foreach ($intiParticipants as $p) {
            $ageOk = $this->validasiSistemService->evaluateAge($p->birth_date, $event)['valid'];
            $idOk = $this->validasiSistemService->evaluateIdentity($p, $event->id)['valid'];
            $docsOk = $p->documents->count() >= $requiredStudentDocs
                && $p->documents->filter(fn (Document $d) => ! empty($d->file_path))->count() >= $requiredStudentDocs;

            if ($ageOk && $idOk && $docsOk) {
                $intiComplete++;
            }
        }

        $missingStep3 = [];
        if ($intiFilled < 6) {
            $missingStep3[] = 'Baru terisi '.$intiFilled.' dari 6 siswa inti (PINRU + 5 Inti).';
        }
        if ($intiComplete < 6) {
            $missingStep3[] = 'Baru '.$intiComplete.' dari 6 siswa inti yang biodata & '.$requiredStudentDocs.' berkasnya lengkap.';
        }
        $step3Done = $intiComplete >= 6;

        $step4Done = in_array($team->registration_status, ['terkunci', 'tahap_1_sah', 'tahap_2_sah'], true);

        $maxUnlockedStep = $team->registration_status !== 'draft'
            ? 4
            : (! $step1Done ? 1 : (! $step2Done ? 2 : (! $step3Done ? 3 : 4)));

        $p1 = ($step1SchoolSaved ? 9 : 0) + (int) round((($kontingenUploaded + $reguUploaded) / max(1, $kontingenTotal + $reguTotal)) * 16);
        $p2 = ($step2AdvisorSaved ? 9 : 0) + (int) round(($advisorUploaded / max(1, $advisorTotal)) * 16);
        $p3 = min(40, (int) round((($intiFilled + $intiComplete) / 12) * 40));
        $p4 = $step4Done ? 10 : 0;

        return [
            'step1_school_saved' => $step1SchoolSaved,
            'step1_kontingen_uploaded' => $kontingenUploaded,
            'step1_kontingen_total' => $kontingenTotal,
            'step1_regu_uploaded' => $reguUploaded,
            'step1_regu_total' => $reguTotal,
            'step1_done' => $step1Done,
            'missing_step1' => $missingStep1,

            'step2_advisor_saved' => $step2AdvisorSaved,
            'step2_docs_uploaded' => $advisorUploaded,
            'step2_docs_total' => $advisorTotal,
            'step2_done' => $step2Done,
            'missing_step2' => $missingStep2,

            'inti_filled' => $intiFilled,
            'cadangan_filled' => $cadanganFilled,
            'inti_complete' => $intiComplete,
            'step3_done' => $step3Done,
            'missing_step3' => $missingStep3,

            'step4_done' => $step4Done,
            'max_unlocked_step' => $maxUnlockedStep,
            'percent' => min(100, $p1 + $p2 + $p3 + $p4),
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $kontingenDocs
     * @return array<string, mixed>|null
     */
    public function formatTeamData(?Team $team, Event $event, array $kontingenDocs): ?array
    {
        if (! $team) {
            return null;
        }

        $this->syaratBerkasService->ensureDocumentsForTeam($team);
        $team->load(['documents.verifier', 'documents.stage2Verifier']);

        $editable = $this->jadwalPendaftaranService->canKwarcabEditTeam($team, $event);
        $reguDocs = $team->documents->map(fn (Document $d) => $this->mapDocPayload($d))->values()->all();

        $advisor = $team->advisor;
        $advisorDocs = [];
        if ($advisor) {
            $this->syaratBerkasService->ensureDocumentsForAdvisor($advisor);
            $advisor->load(['documents.verifier', 'documents.stage2Verifier']);
            $advisorDocs = $advisor->documents->map(fn (Document $d) => $this->mapDocPayload($d))->values()->all();
        }

        $participants = $team->participants
            ->where('stage1_status', '!=', 'diganti_cadangan')
            ->sortBy('slot_number')
            ->map(function (Participant $p) use ($event) {
                $this->syaratBerkasService->ensureDocumentsForParticipant($p);
                $p->load(['documents.verifier', 'documents.stage2Verifier']);

                $ageCheck = $this->validasiSistemService->evaluateAge($p->birth_date, $event);
                $idCheck = $this->validasiSistemService->evaluateIdentity($p, $event->id);
                $docs = $p->documents->map(fn (Document $d) => $this->mapDocPayload($d))->values()->all();

                $totalDocs = count($docs);
                $docsCol = collect($docs);
                $uploadedDocs = $docsCol->filter(fn ($d) => ! empty($d['file_path']))->count();
                $checkedDocs = $docsCol->whereIn('status', ['valid', 'tolak'])->count();
                $validDocs = $docsCol->where('status', 'valid')->count();
                $rejectedDocs = $docsCol->where('status', 'tolak')->count();
                $uncheckedDocs = $docsCol->filter(fn ($d) => ! empty($d['file_path']) && $d['status'] === 'menunggu')->count();
                $stage2ValidDocs = $docsCol->where('stage2_status', 'sesuai_fisik')->count();
                $stage2RejectedDocs = $docsCol->where('stage2_status', 'tidak_sesuai')->count();

                $rawScore = $totalDocs > 0 ? (int) round(($validDocs / $totalDocs) * 100) : 0;
                $verificationScore = (! $ageCheck['valid'] || ! $idCheck['valid'])
                    ? max(0, $rawScore - 20)
                    : $rawScore;

                $stage1Verifiers = $docsCol->pluck('verifier_name')->filter()->unique()->values()->all();
                $stage2Verifiers = $docsCol->pluck('stage2_verifier_name')->filter()->unique()->values()->all();

                $issues = [];
                if (! $ageCheck['valid']) {
                    $issues[] = 'Usia: '.$ageCheck['label'];
                }
                if (! $idCheck['valid']) {
                    $issues[] = 'Identitas: '.$idCheck['summary'];
                }
                foreach ($docsCol->where('status', 'tolak') as $rd) {
                    $issues[] = $rd['doc_label'].' ditolak online'.($rd['note'] ? ': '.$rd['note'] : '');
                }
                foreach ($docsCol->where('stage2_status', 'tidak_sesuai') as $r2) {
                    $issues[] = $r2['doc_label'].' tidak sesuai fisik'.($r2['stage2_note'] ? ': '.$r2['stage2_note'] : '');
                }

                return [
                    'model' => $p,
                    'photo_url' => $this->identitasKontingenService->participantPhotoUrl($p),
                    'age' => $ageCheck['age'],
                    'age_valid' => $ageCheck['valid'],
                    'age_label' => $ageCheck['label'],
                    'identity_check' => $idCheck,
                    'docs' => $docs,
                    'total_docs' => $totalDocs,
                    'uploaded_docs' => $uploadedDocs,
                    'checked_docs' => $checkedDocs,
                    'unchecked_docs' => $uncheckedDocs,
                    'valid_docs' => $validDocs,
                    'rejected_docs' => $rejectedDocs,
                    'stage2_valid_docs' => $stage2ValidDocs,
                    'stage2_rejected_docs' => $stage2RejectedDocs,
                    'verification_score' => $verificationScore,
                    'stage1_verifiers' => $stage1Verifiers,
                    'stage2_verifiers' => $stage2Verifiers,
                    'issues' => $issues,
                    'is_complete' => $ageCheck['valid'] && $idCheck['valid'] && $uploadedDocs >= $totalDocs && $rejectedDocs === 0 && $stage2RejectedDocs === 0,
                ];
            })->values();

        $reservesAvailable = $participants->filter(function ($item) {
            $m = $item['model'];

            return $m->slot_type === 'cadangan' && $m->stage1_status !== 'diganti_cadangan' && $item['age_valid'];
        })->values();

        $stepProgress = $this->evaluateStepProgress($team, $event);
        $readiness = $this->evaluateTeamReadiness($team, $event);

        $summarizeDocs = fn (array $docs): array => [
            'total' => count($docs),
            'uploaded' => collect($docs)->filter(fn ($d) => ! empty($d['file_path']))->count(),
            'valid' => collect($docs)->where('status', 'valid')->count(),
            'rejected' => collect($docs)->where('status', 'tolak')->count(),
            'checked' => collect($docs)->whereIn('status', ['valid', 'tolak'])->count(),
            'verifiers' => collect($docs)->pluck('verifier_name')->filter()->unique()->values()->all(),
        ];

        $studentsSahCount = $participants->filter(fn ($r) => $r['model']->stage1_status === 'sah' && empty($r['issues']))->count();
        $studentsIssueCount = $participants->filter(fn ($r) => ! empty($r['issues']))->count();
        $studentsWaitingCount = max(0, $participants->count() - $studentsSahCount - $studentsIssueCount);

        $allDocs = collect()
            ->merge($kontingenDocs)
            ->merge($reguDocs)
            ->merge($advisorDocs)
            ->merge($participants->flatMap(fn ($item) => $item['docs']));

        $rejectedDocsList = collect()
            ->merge(collect($reguDocs)->where('status', 'tolak')->map(fn ($d) => array_merge($d, ['tahap' => 1, 'participant_id' => null])))
            ->merge(collect($advisorDocs)->where('status', 'tolak')->map(fn ($d) => array_merge($d, ['tahap' => 2, 'participant_id' => null])))
            ->merge(collect($reguDocs)->merge($advisorDocs)->where('stage2_status', 'tidak_sesuai')->map(fn ($d) => array_merge($d, [
                'tahap' => 2,
                'participant_id' => null,
                'note' => $d['stage2_note'] ?: 'Berkas fisik perlu ditindaklanjuti.',
            ])))
            ->merge($participants->flatMap(function ($row) {
                return collect($row['docs'])->where('status', 'tolak')->map(fn ($d) => array_merge($d, [
                    'tahap' => 3,
                    'participant_id' => $row['model']->id,
                    'participant_name' => $row['model']->full_name,
                ]));
            }))
            ->merge($participants->flatMap(function ($row) {
                return collect($row['docs'])->where('stage2_status', 'tidak_sesuai')->map(fn ($d) => array_merge($d, [
                    'tahap' => 3,
                    'participant_id' => $row['model']->id,
                    'participant_name' => $row['model']->full_name,
                    'note' => $d['stage2_note'] ?: 'Berkas fisik perlu ditindaklanjuti.',
                ]));
            }))
            ->values();

        return [
            'model' => $team,
            'editable' => $editable,
            'status_ui' => $this->identitasKontingenService->teamStatusUi($team->registration_status),
            'pinru_name' => $participants->firstWhere('model.slot_number', 1)['model']->full_name ?? 'Belum diisi',
            'regu_docs' => $reguDocs,
            'regu_docs_summary' => $summarizeDocs($reguDocs),
            'kontingen_docs_summary' => $summarizeDocs($kontingenDocs),
            'advisor' => $advisor,
            'advisor_photo_url' => $this->identitasKontingenService->advisorPhotoUrl($advisor, $team->gender),
            'advisor_docs' => $advisorDocs,
            'advisor_summary' => $summarizeDocs($advisorDocs),
            'participants' => $participants,
            'participants_count' => $participants->count(),
            'students_sah_count' => $studentsSahCount,
            'students_issue_count' => $studentsIssueCount,
            'students_waiting_count' => $studentsWaitingCount,
            'reserves_available' => $reservesAvailable,
            'step_progress' => $stepProgress,
            'readiness' => $readiness,
            'appeals' => $team->appeals,
            'total_docs' => $allDocs->count(),
            'uploaded_docs' => $allDocs->filter(fn ($d) => ! empty($d['file_path']))->count(),
            'checked_docs' => $allDocs->whereIn('status', ['valid', 'tolak'])->count(),
            'rejected_docs' => $rejectedDocsList,
        ];
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    public function simpanDataKwarcab(Kwarcab $kwarcab, array $validated, User $actor): void
    {
        $kwarcab->update($validated);

        $kwTitle = $this->identitasKontingenService->kwarcabTitle($kwarcab->name);
        $msg = $kwTitle.' memperbarui data identitas & kontak resmi Kwarcab.';

        $this->logAktivitasService->catatLog('kwarcab_ubah_profil', $msg, 'berhasil', Kwarcab::class, $kwarcab->id, actor: $actor);
        $this->notifikasiSistemService->kirimKeKwarda(
            'administrasi',
            'Pembaruan Data Kwarcab · '.$kwTitle,
            $msg,
            route('panitia.administrasi.kwarcab', ['kwarcab' => $kwarcab->id], false),
            $actor
        );
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    public function simpanPinkoncab(Kwarcab $kwarcab, Event $event, string $gender, array $validated, ?UploadedFile $photo, User $actor): ContingentLeader
    {
        $existing = ContingentLeader::where('event_id', $event->id)
            ->where('kwarcab_id', $kwarcab->id)
            ->where('gender', $gender)
            ->first();

        $photoPath = $existing?->photo_path;
        if ($photo) {
            $photoPath = $photo->store('foto/pinkoncab/kwarcab-'.$kwarcab->code, 'local');
        }

        $leader = ContingentLeader::updateOrCreate(
            [
                'event_id' => $event->id,
                'kwarcab_id' => $kwarcab->id,
                'gender' => $gender,
            ],
            [
                'full_name' => $validated['full_name'],
                'nta_number' => $validated['nta_number'],
                'phone' => $validated['phone'],
                'bpjs_number' => $validated['bpjs_number'],
                'photo_path' => $photoPath,
            ]
        );

        if ($gender === 'putra') {
            $kwarcab->update([
                'contingent_leader_name' => $validated['full_name'],
                'contingent_leader_nta' => $validated['nta_number'],
                'contingent_leader_phone' => $validated['phone'],
            ]);
        }

        $this->syaratBerkasService->ensureDocumentsForPinkoncab($leader);
        $this->sinkronisasiStatusService->syncPinkoncab($leader);

        $kwTitle = $this->identitasKontingenService->kwarcabTitle($kwarcab->name);
        $msg = $kwTitle.' menyimpan Pimpinan Kontingen ('.($gender === 'putra' ? 'Putra' : 'Putri').'): '.$leader->full_name.'.';

        $this->logAktivitasService->catatLog('kwarcab_simpan_pinkoncab', $msg, 'berhasil', ContingentLeader::class, $leader->id, actor: $actor);
        $this->notifikasiSistemService->kirimKeKwarda(
            'administrasi',
            'Data Pinkoncab Diperbarui · '.$kwTitle,
            $msg,
            route('panitia.administrasi.kwarcab', ['kwarcab' => $kwarcab->id, 'tab' => $gender], false),
            $actor
        );

        return $leader;
    }

    /**
     * @param  array{contact_person: string, contact_phone: string}  $validated
     */
    public function simpanProfilKwarcab(Kwarcab $kwarcab, array $validated, User $actor): void
    {
        $kwarcab->update($validated);
        $this->logAktivitasService->catatLog('kwarcab_ubah_profil', 'Kontak Kwarcab diperbarui: '.$kwarcab->name, 'berhasil', Kwarcab::class, $kwarcab->id, actor: $actor);
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    public function perbaruiInfoRegu(Team $team, Kwarcab $kwarcab, array $validated, User $actor): void
    {
        $team->update($validated);
        if ($team->advisor) {
            $team->advisor->update(['school_name' => $validated['school_name']]);
        }

        $kwTitle = $this->identitasKontingenService->kwarcabTitle($kwarcab->name);
        $msg = $kwTitle.' menyimpan draft asal sekolah & nama regu '.($team->gender === 'putra' ? 'Putra' : 'Putri').'.';

        $this->logAktivitasService->catatLog('kwarcab_ubah_regu', $msg, 'berhasil', Team::class, $team->id, actor: $actor);
        $this->notifikasiSistemService->kirimKeKwarda(
            'administrasi',
            'Pembaruan Info Regu · '.$kwTitle,
            $msg,
            route('panitia.administrasi.kwarcab', ['kwarcab' => $kwarcab->id, 'tab' => $team->gender], false),
            $actor
        );
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    public function simpanBindamping(Team $team, Kwarcab $kwarcab, array $validated, ?UploadedFile $photo, User $actor): TeamAdvisor
    {
        $photoPath = $team->advisor?->photo_path;
        if ($photo) {
            $photoPath = $photo->store('foto/bindamping/kwarcab-'.$kwarcab->code, 'local');
        }

        $advisor = TeamAdvisor::updateOrCreate(
            ['team_id' => $team->id],
            [
                'full_name' => $validated['full_name'],
                'nta_number' => $validated['nta_number'],
                'phone' => $validated['phone'],
                'school_name' => $team->school_name,
                'qualification' => $validated['qualification'],
                'bpjs_number' => $validated['bpjs_number'],
                'photo_path' => $photoPath,
            ]
        );

        $this->syaratBerkasService->ensureDocumentsForAdvisor($advisor);
        $this->sinkronisasiStatusService->syncAdvisor($advisor);

        $kwTitle = $this->identitasKontingenService->kwarcabTitle($kwarcab->name);
        $msg = $kwTitle.' menyimpan Pembina Pendamping '.$advisor->full_name.' ('.($team->gender === 'putra' ? 'Putra' : 'Putri').').';

        $this->logAktivitasService->catatLog('kwarcab_simpan_bindamping', $msg, 'berhasil', TeamAdvisor::class, $advisor->id, actor: $actor);
        $this->notifikasiSistemService->kirimKeKwarda(
            'administrasi',
            'Data Bindamping Diperbarui · '.$kwTitle,
            $msg,
            route('panitia.administrasi.kwarcab', ['kwarcab' => $kwarcab->id, 'tab' => $team->gender], false),
            $actor
        );

        return $advisor;
    }

    public function kirimRegu(Team $team, Kwarcab $kwarcab, User $actor): void
    {
        $team->update([
            'registration_status' => 'terkunci',
            'locked_at' => now(),
            'is_unlocked_for_revision' => false,
        ]);

        $this->sinkronisasiStatusService->syncTeam($team);

        $kwTitle = $this->identitasKontingenService->kwarcabTitle($kwarcab->name);
        $msg = $kwTitle.' mengirim dan mengunci pendaftaran Regu '.($team->gender === 'putra' ? 'Putra' : 'Putri').' ke Tim Verifikasi Kwarda.';

        $this->logAktivitasService->catatLog('kwarcab_kirim_kunci', $msg, 'berhasil', Team::class, $team->id, actor: $actor);
        $this->notifikasiSistemService->kirimKeKwarda(
            'administrasi',
            'Regu Dikunci & Siap Verifikasi · '.$kwTitle,
            $msg,
            route('panitia.administrasi.kwarcab', ['kwarcab' => $kwarcab->id, 'tab' => $team->gender], false),
            $actor
        );
    }

    /**
     * @return array{ok: bool, error?: string, reserve?: Participant, target_label?: string}
     */
    public function promosiCadangan(Team $team, Kwarcab $kwarcab, Event $event, int $targetParticipantId, int $reserveParticipantId, User $actor): array
    {
        $target = Participant::where('team_id', $team->id)->where('id', $targetParticipantId)->firstOrFail();
        $reserve = Participant::where('team_id', $team->id)->where('id', $reserveParticipantId)->firstOrFail();

        if ($target->slot_type !== 'inti' || $reserve->slot_type !== 'cadangan') {
            return ['ok' => false, 'error' => 'Pilihan slot promosi cadangan tidak valid.'];
        }

        $reserveAge = $this->validasiSistemService->evaluateAge($reserve->birth_date, $event);
        if (! $reserveAge['valid']) {
            return ['ok' => false, 'error' => 'Peserta cadangan terpilih belum memenuhi syarat usia.'];
        }

        $targetSlot = $target->slot_number;
        $targetLabel = $target->slot_label;
        $targetIsPinru = $target->is_pinru;
        $reserveSlot = $reserve->slot_number;
        $reserveLabel = $reserve->slot_label;

        DB::transaction(function () use ($target, $reserve, $targetSlot, $targetLabel, $targetIsPinru, $reserveSlot, $reserveLabel) {
            $target->update(['slot_number' => 255]);

            $reserve->update([
                'slot_number' => $targetSlot,
                'slot_type' => 'inti',
                'is_pinru' => $targetIsPinru,
                'slot_label' => $targetLabel,
                'replaced_from_id' => $target->id,
            ]);

            $target->update([
                'slot_number' => $reserveSlot,
                'slot_type' => 'cadangan',
                'is_pinru' => false,
                'slot_label' => $reserveLabel,
                'stage1_status' => 'diganti_cadangan',
                'stage2_status' => 'belum_daftar_ulang',
            ]);
        });

        $this->sinkronisasiStatusService->syncParticipant($reserve);
        $this->sinkronisasiStatusService->syncTeam($team);

        $kwTitle = $this->identitasKontingenService->kwarcabTitle($kwarcab->name);
        $msg = $kwTitle.' mempromosikan '.$reserve->full_name.' menggantikan '.$target->full_name.' pada slot '.$targetLabel.'.';

        $this->logAktivitasService->catatLog('kwarcab_promosi_cadangan', $msg, 'berhasil', Team::class, $team->id, actor: $actor);
        $this->notifikasiSistemService->kirimKeKwarda(
            'administrasi',
            'Promosi Cadangan ke Tim Inti · '.$kwTitle,
            $msg,
            route('panitia.administrasi.kwarcab', ['kwarcab' => $kwarcab->id, 'tab' => $team->gender, 'peserta' => $reserve->id], false),
            $actor
        );

        return ['ok' => true, 'reserve' => $reserve, 'target_label' => $targetLabel];
    }
}
