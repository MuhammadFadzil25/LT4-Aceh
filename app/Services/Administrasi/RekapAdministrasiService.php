<?php

namespace App\Services\Administrasi;

use App\Models\Document;
use App\Models\Event;
use App\Models\Kwarcab;
use App\Models\Participant;
use App\Models\Team;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use ZipArchive;

class RekapAdministrasiService
{
    public function __construct(
        private readonly SyaratBerkasService $syaratBerkasService,
        private readonly IdentitasKontingenService $identitasKontingenService,
        private readonly ValidasiSistemService $validasiSistemService,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function formatDocumentItem(Document $doc): array
    {
        return [
            'id' => $doc->id,
            'doc_label' => $doc->doc_label,
            'doc_type' => $doc->doc_type,
            'file_path' => $doc->file_path,
            'original_filename' => $doc->original_filename,
            'file_info' => $this->validasiSistemService->evaluateDocumentFile($doc),
            'view_url' => route('dokumen.lihat', $doc),
            'download_url' => route('dokumen.unduh', $doc),
            'stage1_status' => $doc->stage1_status,
            'stage1_note' => $doc->stage1_note,
            'stage1_verifier_name' => $doc->verifier?->name,
            'stage1_verified_at' => $doc->verified_at ? $doc->verified_at->timezone('Asia/Jakarta')->translatedFormat('d M Y · H:i').' WIB' : null,
            'stage2_status' => $doc->stage2_status,
            'stage2_note' => $doc->stage2_note,
            'stage2_verifier_name' => $doc->stage2Verifier?->name,
            'stage2_verified_at' => $doc->stage2_verified_at ? $doc->stage2_verified_at->timezone('Asia/Jakarta')->translatedFormat('d M Y · H:i').' WIB' : null,
        ];
    }

    /**
     * @return array{kwarcabRows: array<int, array<string, mixed>>, summary: array<string, int>}
     */
    public function ringkasanKwarda(Event $event): array
    {
        $kwarcabs = Kwarcab::with([
            'documents.verifier',
            'teams' => fn ($q) => $q->where('event_id', $event->id)->with([
                'documents.verifier',
                'advisor.documents.verifier',
                'participants.documents.verifier',
            ]),
        ])
            ->orderBy('code')
            ->get();

        $kontingenRequired = count(SyaratBerkasService::KONTINGEN_DOCS);
        $reguRequired = count(SyaratBerkasService::REGU_DOCS) * 2;
        $advisorRequired = count(SyaratBerkasService::BINDAMPING_DOCS) * 2;
        $participantRequiredMax = 20 * count(SyaratBerkasService::PARTICIPANT_DOCS);
        $fullExpectedPerKwarcab = $kontingenRequired + $reguRequired + $advisorRequired + $participantRequiredMax;

        $rows = $kwarcabs->map(function (Kwarcab $kw) use ($fullExpectedPerKwarcab) {
            $putra = $kw->teams->firstWhere('gender', 'putra');
            $putri = $kw->teams->firstWhere('gender', 'putri');

            $activeParticipants = collect()
                ->merge($putra?->participants ?? [])
                ->merge($putri?->participants ?? [])
                ->where('stage1_status', '!=', 'diganti_cadangan');

            $intiParticipants = $activeParticipants->where('slot_type', 'inti');

            $allDocs = collect()
                ->merge($kw->documents ?? [])
                ->merge($putra?->documents ?? [])
                ->merge($putri?->documents ?? [])
                ->merge($putra?->advisor?->documents ?? [])
                ->merge($putri?->advisor?->documents ?? [])
                ->merge($activeParticipants->flatMap->documents);

            $uploadedDocs = $allDocs->filter(fn (Document $d) => ! empty($d->file_path))->count();
            $expectedDocs = max($fullExpectedPerKwarcab, $allDocs->count());
            $checkedDocs = $allDocs->whereIn('stage1_status', ['valid', 'tolak'])->count();
            $validDocs = $allDocs->where('stage1_status', 'valid')->count();
            $rejectedDocs = $allDocs->where('stage1_status', 'tolak')->count();
            $pendingCheckDocs = $uploadedDocs - $checkedDocs;

            $submittedTeams = $kw->teams->filter(fn (Team $team) => $team->locked_at !== null
                || in_array($team->registration_status, ['terkunci', 'tahap_1_revisi', 'tahap_1_sah', 'tahap_2_sah'], true)
            );
            $sudahSubmit = $submittedTeams->isNotEmpty();
            $latestSubmittedAt = $submittedTeams->pluck('locked_at')->filter()->sortDesc()->first();
            $submittedAtLabel = $latestSubmittedAt
                ? $latestSubmittedAt->copy()->timezone('Asia/Jakarta')->translatedFormat('d M Y · H:i').' WIB'
                : null;

            $hasAnyTeam = $kw->teams->isNotEmpty();
            $allStage2 = $hasAnyTeam && $kw->teams->every(fn (Team $t) => $t->registration_status === 'tahap_2_sah');
            $allStage1Or2 = $hasAnyTeam && $kw->teams->every(fn (Team $t) => in_array($t->registration_status, ['tahap_1_sah', 'tahap_2_sah'], true));

            if ($allStage2) {
                $statusUi = $this->identitasKontingenService->unifiedAdminStatus('tahap_2_sah');
                $stageKey = 'lolos_lapangan';
            } elseif ($allStage1Or2) {
                $statusUi = $this->identitasKontingenService->unifiedAdminStatus('tahap_1_sah');
                $stageKey = 'lolos_administrasi';
            } elseif ($sudahSubmit) {
                $statusUi = $this->identitasKontingenService->unifiedAdminStatus('terkunci');
                $stageKey = 'proses_verifikasi';
            } else {
                $statusUi = $this->identitasKontingenService->unifiedAdminStatus('draft');
                $stageKey = 'belum_submit';
            }

            $flaggedParticipants = $activeParticipants->filter(function (Participant $p) {
                return $p->stage1_status === 'ditolak'
                    || $p->documents->where('stage1_status', 'tolak')->isNotEmpty()
                    || $p->documents->where('stage2_status', 'tidak_sesuai')->isNotEmpty();
            })->count();

            $passedIntiCount = $intiParticipants->filter(function (Participant $p) {
                return in_array($p->stage1_status, ['sah'], true)
                    && $p->documents->where('stage1_status', 'tolak')->isEmpty()
                    && $p->documents->where('stage2_status', 'tidak_sesuai')->isEmpty();
            })->count();

            if ($flaggedParticipants > 0) {
                $participantNote = $flaggedParticipants.' siswa perlu ganti cadangan';
                $participantNoteTone = 'text-[#B45309] font-semibold';
            } elseif ($rejectedDocs > 0) {
                $participantNote = $rejectedDocs.' berkas perlu ditindaklanjuti';
                $participantNoteTone = 'text-[#B45309] font-semibold';
            } elseif ($intiParticipants->count() > 0 && $passedIntiCount === $intiParticipants->count()) {
                $participantNote = 'Lolos semua ('.$passedIntiCount.'/'.$intiParticipants->count().' inti)';
                $participantNoteTone = 'text-[#15803D] font-semibold';
            } elseif ($uploadedDocs > 0 && $pendingCheckDocs > 0) {
                $participantNote = 'Menunggu cek ('.$checkedDocs.'/'.$uploadedDocs.' berkas)';
                $participantNoteTone = 'text-slate-600';
            } elseif ($activeParticipants->count() > 0) {
                $participantNote = $activeParticipants->count().' peserta terdata';
                $participantNoteTone = 'text-slate-600';
            } else {
                $participantNote = 'Belum ada peserta';
                $participantNoteTone = 'text-slate-400';
            }

            $plots = collect([$putra?->camp_plot, $putri?->camp_plot])->filter()->unique()->values();
            $campPlotLabel = $plots->isNotEmpty() ? $plots->implode(' · ') : 'Belum Ditetapkan';

            $kitCount = $kw->teams->whereNotNull('kit_received_at')->count();
            if ($hasAnyTeam && $kitCount === $kw->teams->count()) {
                $kitStatusLabel = 'Sudah Diberikan';
                $kitDelivered = true;
            } elseif ($kitCount > 0) {
                $kitStatusLabel = 'Sebagian Diberikan ('.$kitCount.'/'.$kw->teams->count().')';
                $kitDelivered = false;
            } else {
                $kitStatusLabel = 'Belum Diberikan';
                $kitDelivered = false;
            }

            $reviewedDocs = $allDocs->filter(fn (Document $doc) => $doc->verified_by !== null
                && in_array($doc->stage1_status, ['valid', 'tolak'], true));
            $latestReview = $reviewedDocs->sortByDesc(fn (Document $doc) => $doc->verified_at?->timestamp ?? 0)->first();

            $cleanName = $this->identitasKontingenService->cleanRegionName($kw->name);

            return [
                'id' => $kw->id,
                'clean_name' => $cleanName,
                'kwarcab_title' => 'Kwarcab '.$cleanName,
                'official_name' => $kw->name,
                'region_type' => $kw->region_type,
                'contact_person' => $kw->contact_person ?: 'Koordinator '.$cleanName,
                'contact_phone' => $kw->contact_phone ?: '-',
                'putra_school' => $putra?->school_name ?: 'Belum diisi',
                'putri_school' => $putri?->school_name ?: 'Belum diisi',
                'putra_pinru' => $putra?->participants->firstWhere('slot_number', 1)?->full_name ?: 'Belum diisi',
                'putri_pinru' => $putri?->participants->firstWhere('slot_number', 1)?->full_name ?: 'Belum diisi',
                'participants_count' => $activeParticipants->count(),
                'uploaded_docs' => $uploadedDocs,
                'expected_docs' => $expectedDocs,
                'checked_docs' => $checkedDocs,
                'valid_docs' => $validDocs,
                'rejected_docs' => $rejectedDocs,
                'flagged_participants' => $flaggedParticipants,
                'participant_note' => $participantNote,
                'participant_note_tone' => $participantNoteTone,
                'camp_plot_label' => $campPlotLabel,
                'kit_status_label' => $kitStatusLabel,
                'kit_delivered' => $kitDelivered,
                'status_ui' => $statusUi,
                'stage_key' => $stageKey,
                'verification_admin' => $latestReview?->verifier?->name,
                'sudah_submit' => $sudahSubmit,
                'submitted_at_label' => $submittedAtLabel,
                'is_proses_verifikasi' => $stageKey === 'proses_verifikasi',
                'is_lolos_administrasi' => $stageKey === 'lolos_administrasi',
                'is_lolos_lapangan' => $stageKey === 'lolos_lapangan',
                'is_belum_submit' => $stageKey === 'belum_submit',
                'detail_url' => route('panitia.administrasi.kwarcab', $kw),
            ];
        });

        return [
            'kwarcabRows' => $rows->values()->all(),
            'summary' => [
                'total_kwarcab' => $rows->count(),
                'sudah_submit' => $rows->where('sudah_submit', true)->count(),
                'proses_verifikasi' => $rows->where('is_proses_verifikasi', true)->count(),
                'lolos_administrasi' => $rows->where('is_lolos_administrasi', true)->count(),
                'lolos_lapangan' => $rows->where('is_lolos_lapangan', true)->count(),
                'belum_submit' => $rows->where('is_belum_submit', true)->count(),
                'total_uploaded_docs' => $rows->sum('uploaded_docs'),
                'total_checked_docs' => $rows->sum('checked_docs'),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function detailKwarcab(Event $event, Kwarcab $kwarcab, ?string $requestedTab = 'putra'): array
    {
        $this->syaratBerkasService->ensureDocumentsForKwarcab($kwarcab);
        $kwarcab->load(['documents.verifier', 'documents.stage2Verifier']);
        $kontingenDocs = $kwarcab->documents->map(fn (Document $d) => $this->formatDocumentItem($d))->values()->all();

        $teams = Team::with([
            'documents.verifier',
            'documents.stage2Verifier',
            'advisor.documents.verifier',
            'advisor.documents.stage2Verifier',
            'participants.documents.verifier',
            'participants.documents.stage2Verifier',
            'appeals.participant',
            'appeals.reviewer',
            'kitHandedBy',
        ])
            ->where('event_id', $event->id)
            ->where('kwarcab_id', $kwarcab->id)
            ->get()
            ->keyBy('gender');

        $formatTeam = function (?Team $team) use ($event) {
            if (! $team) {
                return null;
            }

            $this->syaratBerkasService->ensureDocumentsForTeam($team);
            $team->load(['documents.verifier', 'documents.stage2Verifier']);

            $reguDocs = $team->documents->map(fn (Document $d) => $this->formatDocumentItem($d))->values()->all();

            $advisor = $team->advisor;
            $advisorDocs = [];
            if ($advisor) {
                $this->syaratBerkasService->ensureDocumentsForAdvisor($advisor);
                $advisor->load(['documents.verifier', 'documents.stage2Verifier']);
                $advisorDocs = $advisor->documents->map(fn (Document $d) => $this->formatDocumentItem($d))->values()->all();
            }

            $participants = $team->participants->map(function (Participant $p) use ($event) {
                $this->syaratBerkasService->ensureDocumentsForParticipant($p);
                $p->load(['documents.verifier', 'documents.stage2Verifier']);

                $ageCheck = $this->validasiSistemService->evaluateAge($p->birth_date, $event);
                $identityCheck = $this->validasiSistemService->evaluateIdentity($p, $event->id);
                $docs = $p->documents->map(fn (Document $d) => $this->formatDocumentItem($d))->values()->all();

                $totalDocs = count($docs);
                $berkasChecked = collect($docs)->whereIn('stage1_status', ['valid', 'tolak'])->count();
                $berkasValid = collect($docs)->where('stage1_status', 'valid')->count();
                $berkasTolak = collect($docs)->where('stage1_status', 'tolak')->count();

                $lapanganChecked = collect($docs)->whereIn('stage2_status', ['sesuai_fisik', 'tidak_sesuai'])->count();
                $lapanganSesuai = collect($docs)->where('stage2_status', 'sesuai_fisik')->count();
                $lapanganTolak = collect($docs)->where('stage2_status', 'tidak_sesuai')->count();

                $slotSubtitle = trim(str_replace(' (PINRU)', '', $p->slot_label));
                $positionLabel = $p->is_pinru
                    ? 'PINRU'
                    : ($p->slot_type === 'cadangan'
                        ? 'Cadangan '.max(1, $p->slot_number - 6)
                        : 'Inti '.$p->slot_number);

                $pendingBerkasIds = collect($docs)
                    ->filter(fn (array $d) => ($d['file_info']['uploaded'] ?? false) && $d['stage1_status'] !== 'valid')
                    ->pluck('id')
                    ->values()
                    ->all();

                return [
                    'model' => $p,
                    'photo_url' => $this->identitasKontingenService->participantPhotoUrl($p),
                    'slot_subtitle' => $slotSubtitle,
                    'position_label' => $positionLabel,
                    'birth_date_label' => $p->birth_date?->translatedFormat('d M Y') ?? '-',
                    'age' => $ageCheck['age'],
                    'age_valid' => $ageCheck['valid'],
                    'age_label' => $ageCheck['label'],
                    'identity_complete' => $identityCheck['valid'],
                    'identity_check' => $identityCheck,
                    'docs' => $docs,
                    'total_docs' => $totalDocs,
                    'berkas_checked' => $berkasChecked,
                    'berkas_valid' => $berkasValid,
                    'berkas_tolak' => $berkasTolak,
                    'lapangan_checked' => $lapanganChecked,
                    'lapangan_sesuai' => $lapanganSesuai,
                    'lapangan_tolak' => $lapanganTolak,
                    'pending_berkas_ids' => $pendingBerkasIds,
                    'can_bulk_berkas' => count($pendingBerkasIds) > 0 && $p->stage1_status !== 'diganti_cadangan',
                    'can_bulk_field' => $berkasValid === $totalDocs && $totalDocs > 0 && $lapanganSesuai < $totalDocs && $p->stage1_status !== 'diganti_cadangan',
                ];
            })->values();

            $allDocs = $participants->flatMap(fn ($item) => $item['docs']);
            $activeInti = $participants->filter(fn ($item) => $item['model']->slot_type === 'inti' && $item['model']->stage1_status !== 'diganti_cadangan');
            $intiPassedCount = $activeInti->filter(fn ($item) => $item['model']->stage1_status === 'sah' && $item['berkas_tolak'] === 0 && $item['lapangan_tolak'] === 0 && $item['age_valid'] && $item['identity_complete'])->count();

            return [
                'model' => $team,
                'display_name' => $this->identitasKontingenService->teamDisplayName($team),
                'status_ui' => $this->identitasKontingenService->unifiedAdminStatus($team->registration_status),
                'pinru_name' => $team->participants->firstWhere('slot_number', 1)?->full_name ?: 'Belum diisi',
                'regu_docs' => $reguDocs,
                'advisor' => $advisor,
                'advisor_photo_url' => $this->identitasKontingenService->advisorPhotoUrl($advisor, $team->gender),
                'advisor_docs' => $advisorDocs,
                'appeals' => $team->appeals,
                'participants' => $participants,
                'participant_ids' => $participants->pluck('model.id')->values()->all(),
                'inti_passed_count' => $intiPassedCount,
                'inti_total_count' => $activeInti->count(),
                'total_docs' => $allDocs->count(),
                'checked_docs' => $allDocs->whereIn('stage1_status', ['valid', 'tolak'])->count(),
                'valid_docs' => $allDocs->where('stage1_status', 'valid')->count(),
                'rejected_docs' => $allDocs->where('stage1_status', 'tolak')->count(),
            ];
        };

        $putraData = $formatTeam($teams->get('putra'));
        $putriData = $formatTeam($teams->get('putri'));

        $initialTab = $requestedTab === 'putri' ? 'putri' : 'putra';
        if ($initialTab === 'putra' && ! $putraData && $putriData) {
            $initialTab = 'putri';
        } elseif ($initialTab === 'putri' && ! $putriData && $putraData) {
            $initialTab = 'putra';
        }

        $cleanName = $this->identitasKontingenService->cleanRegionName($kwarcab->name);

        return [
            'cleanName' => $cleanName,
            'kwarcabTitle' => 'Kwarcab '.$cleanName,
            'kontingenDocs' => $kontingenDocs,
            'putraData' => $putraData,
            'putriData' => $putriData,
            'initialTab' => $initialTab,
        ];
    }

    public function eksporCsv(Event $event): StreamedResponse
    {
        $kwarcabs = Kwarcab::with([
            'teams' => fn ($q) => $q->where('event_id', $event->id)->with(['advisor', 'participants.documents']),
        ])->orderBy('code')->get();

        $filename = 'rekap-administrasi-lt4-aceh-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($kwarcabs) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'Kode',
                'Kwarcab',
                'Regu',
                'Nama Regu',
                'Asal Sekolah',
                'Pembina Pendamping',
                'Jumlah Peserta Aktif',
                'Berkas Valid',
                'No Urut',
                'Kapling Tenda',
                'No SIM-P',
                'No SIM-T',
                'Kit Diterima',
                'Status',
            ]);

            foreach ($kwarcabs as $kw) {
                $cleanName = 'Kwarcab '.$this->identitasKontingenService->cleanRegionName($kw->name);
                foreach ($kw->teams as $team) {
                    $activeParticipants = $team->participants->where('stage1_status', '!=', 'diganti_cadangan');
                    $validDocs = $activeParticipants->flatMap->documents->where('stage1_status', 'valid')->count();
                    $totalDocs = $activeParticipants->flatMap->documents->count();

                    fputcsv($out, [
                        $kw->code,
                        $cleanName,
                        ucfirst($team->gender),
                        $team->name,
                        $team->school_name ?: '-',
                        $team->advisor?->full_name ?: '-',
                        $activeParticipants->count(),
                        $validDocs.'/'.$totalDocs,
                        $team->order_number ?: '-',
                        $team->camp_plot ?: '-',
                        $team->simp_number ?: '-',
                        $team->simt_number ?: '-',
                        $team->kit_received_at ? 'Sudah ('.$team->kit_receiver_name.')' : 'Belum',
                        $this->identitasKontingenService->unifiedAdminStatus($team->registration_status)['label'],
                    ]);
                }
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array{ok: bool, error?: string, path?: string, name?: string}
     */
    public function buatBundelZipRegu(Team $team): array
    {
        if (! class_exists(ZipArchive::class)) {
            return ['ok' => false, 'error' => 'Ekstensi ZIP belum tersedia di server untuk mengemas paket berkas.'];
        }

        $team->load(['kwarcab.documents', 'documents', 'advisor.documents', 'participants.documents']);
        $cleanRegion = Str::slug($this->identitasKontingenService->cleanRegionName($team->kwarcab?->name ?? 'kwarcab'));
        $zipName = 'berkas-'.$cleanRegion.'-'.$team->gender.'-'.now()->format('Ymd-His').'.zip';
        $tmpPath = tempnam(sys_get_temp_dir(), 'lt4zip_');

        if ($tmpPath === false) {
            return ['ok' => false, 'error' => 'Gagal menyiapkan arsip ZIP sementara di server.'];
        }

        $zip = new ZipArchive;
        if ($zip->open($tmpPath, ZipArchive::OVERWRITE) !== true) {
            @unlink($tmpPath);

            return ['ok' => false, 'error' => 'Gagal membuat file ZIP paket berkas regu.'];
        }

        $added = 0;
        $addDocumentToZip = function (Document $doc, string $folder) use ($zip, &$added): void {
            if (! $doc->file_path || str_contains($doc->file_path, '..') || str_contains($doc->file_path, "\0")) {
                return;
            }
            $disk = Storage::disk('local')->exists($doc->file_path)
                ? Storage::disk('local')
                : (Storage::disk('public')->exists($doc->file_path) ? Storage::disk('public') : null);
            if (! $disk) {
                return;
            }
            $ext = pathinfo($doc->original_filename ?: $doc->file_path, PATHINFO_EXTENSION) ?: 'pdf';
            $entryName = trim($folder, '/').'/'.Str::slug($doc->doc_label ?: $doc->doc_type).'-'.$doc->id.'.'.$ext;
            $zip->addFile($disk->path($doc->file_path), $entryName);
            $added++;
        };

        foreach ($team->kwarcab?->documents ?? [] as $doc) {
            $addDocumentToZip($doc, '01-Kwarcab');
        }
        foreach ($team->documents as $doc) {
            $addDocumentToZip($doc, '02-Regu');
        }
        if ($team->advisor) {
            foreach ($team->advisor->documents as $doc) {
                $addDocumentToZip($doc, '03-Bindamping');
            }
        }
        foreach ($team->participants->where('stage1_status', '!=', 'diganti_cadangan')->sortBy('slot_number') as $participant) {
            $folder = '04-Peserta/'.str_pad((string) $participant->slot_number, 2, '0', STR_PAD_LEFT).'-'.Str::slug($participant->full_name ?: 'peserta');
            foreach ($participant->documents as $doc) {
                $addDocumentToZip($doc, $folder);
            }
        }

        if ($added === 0) {
            $zip->addFromString('INFO.txt', 'Belum ada berkas terunggah untuk regu ini.');
        }

        $zip->close();

        return ['ok' => true, 'path' => $tmpPath, 'name' => $zipName];
    }
}
