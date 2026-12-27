<?php

namespace App\Services\Perlombaan;

use App\Models\Competition;
use App\Models\CompetitionCheckin;
use App\Models\Event;
use App\Models\JudgeAssignment;
use App\Models\RubricCriterion;
use App\Models\Score;
use App\Models\ScoreItem;
use App\Models\ScoreRevision;
use App\Models\Team;
use App\Models\User;
use App\Services\Notifikasi\LogAktivitasService;
use App\Services\Notifikasi\NotifikasiSistemService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class PenilaianJuriService
{
    public function __construct(
        private readonly PapanSkorService $papanSkorService,
        private readonly LogAktivitasService $logAktivitasService,
        private readonly NotifikasiSistemService $notifikasiSistemService,
    ) {}

    /**
     * @return Collection<int, JudgeAssignment>
     */
    public function daftarPenugasanJuri(User $user, Event $event): Collection
    {
        if ($user->role === 'admin_it') {
            return JudgeAssignment::with(['competition.rubricCriteria', 'competition.event', 'competition.judgeAssignments'])
                ->whereHas('competition', fn ($q) => $q->where('event_id', $event->id))
                ->orderBy('competition_id')
                ->orderBy('judge_index')
                ->get()
                ->unique('competition_id')
                ->sortBy(fn (JudgeAssignment $ja) => sprintf('%02d-%s-%s', $ja->competition?->day_number ?? 99, $ja->competition?->start_at?->format('H:i') ?? '99:99', $ja->competition?->code ?? 'ZZZ'))
                ->take(8)
                ->values();
        }

        return JudgeAssignment::with(['competition.rubricCriteria', 'competition.event', 'competition.judgeAssignments'])
            ->where('user_id', $user->id)
            ->whereHas('competition', fn ($q) => $q->where('event_id', $event->id))
            ->get()
            ->filter(fn (JudgeAssignment $ja) => $ja->competition !== null)
            ->sortBy(fn (JudgeAssignment $ja) => sprintf('%02d-%s-%s', $ja->competition->day_number ?? 99, $ja->competition->start_at?->format('H:i') ?? '99:99', $ja->competition->code ?? 'ZZZ'))
            ->values();
    }

    public function resolveAssignment(User $user, Event $event, ?string $compCode = null, ?int $compId = null): ?JudgeAssignment
    {
        $normalizedCode = $compCode ? strtoupper(trim($compCode)) : null;

        if ($user->role === 'admin_it') {
            $query = JudgeAssignment::with(['competition.rubricCriteria', 'competition.event', 'competition.judgeAssignments'])
                ->whereHas('competition', fn ($q) => $q->where('event_id', $event->id));

            if ($compId) {
                $query->where('competition_id', $compId);
            } elseif ($normalizedCode) {
                $query->whereHas('competition', fn ($q) => $q->whereRaw('UPPER(code) = ?', [$normalizedCode]));
            } else {
                $l05 = (clone $query)->whereHas('competition', fn ($q) => $q->where('code', 'L05'))
                    ->orderBy('judge_index')
                    ->first();
                if ($l05) {
                    return $l05;
                }
            }

            return $query->orderBy('competition_id')->orderBy('judge_index')->first();
        }

        $assignments = $this->daftarPenugasanJuri($user, $event);

        if ($compId) {
            return $assignments->firstWhere('competition_id', $compId);
        }

        if ($normalizedCode) {
            return $assignments->first(fn (JudgeAssignment $ja) => strtoupper((string) $ja->competition?->code) === $normalizedCode);
        }

        return $assignments->first();
    }

    /**
     * @return array{state: string, can_input: bool, badge_label: string, banner_title: string, banner_message: string}
     */
    public function statusJendelaNilai(Competition $comp): array
    {
        if ($comp->extended_until && $comp->extended_until->isFuture()) {
            return [
                'state' => 'buka',
                'can_input' => true,
                'badge_label' => 'Perpanjangan Aktif',
                'banner_title' => '',
                'banner_message' => '',
            ];
        }

        if ($comp->status === 'selesai') {
            return [
                'state' => 'selesai',
                'can_input' => false,
                'badge_label' => 'Selesai',
                'banner_title' => 'Input Nilai Sudah Selesai',
                'banner_message' => 'Seluruh proses penilaian untuk mata lomba ini telah selesai dan dikunci.',
            ];
        }

        if ($comp->status === 'eskalasi_telat' || $comp->isScoringDeadlinePassed()) {
            return [
                'state' => 'terkunci',
                'can_input' => false,
                'badge_label' => 'Ditutup',
                'banner_title' => 'Input Nilai Sudah Selesai',
                'banner_message' => 'Batas waktu pengisian nilai telah berakhir. Hubungi Admin IT bila perlu perpanjangan resmi.',
            ];
        }

        if ($comp->status === 'terjadwal' && (! $comp->start_at || now()->lt($comp->start_at))) {
            $startText = $comp->start_at
                ? $comp->start_at->timezone('Asia/Jakarta')->translatedFormat('d M Y · H:i').' WIB'
                : 'sesuai jadwal resmi';

            return [
                'state' => 'belum_mulai',
                'can_input' => false,
                'badge_label' => 'Belum Mulai',
                'banner_title' => 'Belum Masuk Proses Input Nilai',
                'banner_message' => 'Penilaian dijadwalkan mulai pada '.$startText.'. Form input akan terbuka otomatis saat lomba dimulai.',
            ];
        }

        return [
            'state' => 'buka',
            'can_input' => true,
            'badge_label' => 'Input Dibuka',
            'banner_title' => '',
            'banner_message' => '',
        ];
    }

    public function isWindowOpen(Competition $comp): bool
    {
        return $this->statusJendelaNilai($comp)['can_input'];
    }

    /**
     * Format nama regu langsung dari nama daerah (tanpa inisial kode regu).
     */
    public function formatTeamDisplayName(Team $team): string
    {
        $team->loadMissing('kwarcab');
        $cleanRegion = trim((string) preg_replace('/^(Kota|Kab\.|Kabupaten)\s+/iu', '', (string) ($team->kwarcab?->name ?? $team->code)));
        $genderLabel = $team->gender === 'putri' ? 'Putri' : 'Putra';

        return trim($cleanRegion.' '.$genderLabel);
    }

    public function firstPreferredCompetitionCode(User $user, Event $event): ?string
    {
        $assignments = $this->daftarPenugasanJuri($user, $event);
        if ($assignments->isEmpty()) {
            return null;
        }

        $open = $assignments->first(fn (JudgeAssignment $ja) => $ja->competition && $this->statusJendelaNilai($ja->competition)['can_input']);

        return ($open ?? $assignments->first())?->competition?->code;
    }

    /**
     * @return Collection<int, Team>
     */
    private function activeScoringTeams(Event $event): Collection
    {
        return Team::with('kwarcab')
            ->where('event_id', $event->id)
            ->where(function ($q) {
                $q->whereNotNull('order_number')
                    ->orWhereIn('registration_status', ['tahap_1_sah', 'tahap_2_sah', 'terkunci', 'tahap_1_revisi'])
                    ->orWhereHas('kwarcab', fn ($kq) => $kq->where('is_dummy_showcase', true));
            })
            ->orderBy('code')
            ->get();
    }

    /**
     * @return array<string, mixed>
     */
    public function buildDashboardData(User $user, Event $event): array
    {
        $assignments = $this->daftarPenugasanJuri($user, $event);
        $totalTeams = $this->activeScoringTeams($event)->count();

        $competitionItems = [];
        $openCount = 0;
        $totalSubmitted = 0;
        $totalTarget = 0;
        $uploadedSheetsCount = 0;

        if ($assignments->isNotEmpty()) {
            $submittedCounts = Score::whereIn('judge_assignment_id', $assignments->pluck('id'))
                ->whereIn('status', ['submitted', 'overridden'])
                ->selectRaw('judge_assignment_id, COUNT(*) as total')
                ->groupBy('judge_assignment_id')
                ->pluck('total', 'judge_assignment_id');

            foreach ($assignments as $ja) {
                $comp = $ja->competition;
                if (! $comp) {
                    continue;
                }

                $windowInfo = $this->statusJendelaNilai($comp);
                $submitted = (int) ($submittedCounts->get($ja->id) ?? 0);
                $sheetUploaded = ! empty($ja->official_sheet_path);

                if ($windowInfo['can_input']) {
                    $openCount++;
                }
                if ($sheetUploaded) {
                    $uploadedSheetsCount++;
                }

                $totalSubmitted += $submitted;
                $totalTarget += $totalTeams;

                $competitionItems[] = [
                    'id' => $comp->id,
                    'code' => $comp->code,
                    'name' => $comp->name,
                    'day_number' => (int) $comp->day_number,
                    'date_label' => $comp->start_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y') ?? ('Hari '.$comp->day_number),
                    'time_range' => ($comp->start_at?->timezone('Asia/Jakarta')->format('H:i') ?? '--:--').'–'.($comp->end_at?->timezone('Asia/Jakarta')->format('H:i') ?? '--:--').' WIB',
                    'location_post' => $comp->location_post,
                    'judge_initial' => 'Juri '.$ja->judge_index,
                    'initial_label' => 'Juri '.$ja->judge_index,
                    'panel_count' => $comp->judgeAssignments->count(),
                    'submitted_count' => $submitted,
                    'total_teams' => $totalTeams,
                    'progress_percent' => $totalTeams > 0 ? (int) min(100, round(($submitted / $totalTeams) * 100)) : 0,
                    'official_sheet_uploaded' => $sheetUploaded,
                    'window_info' => $windowInfo,
                    'url' => route('juri.penilaian', ['lomba' => $comp->code]),
                ];
            }
        }

        $dayNumbers = collect($competitionItems)->pluck('day_number')->unique()->sort()->values()->all();

        return [
            'user' => $user,
            'activeEvent' => $event,
            'competitions' => $competitionItems,
            'dayNumbers' => $dayNumbers,
            'stats' => [
                'total_competitions' => count($competitionItems),
                'open_competitions' => $openCount,
                'total_submitted' => $totalSubmitted,
                'total_target' => $totalTarget,
                'uploaded_sheets_count' => $uploadedSheetsCount,
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function buildWorkspaceData(User $user, Event $event, ?string $compCode = null, ?string $tabQuery = null): array
    {
        $assignments = $this->daftarPenugasanJuri($user, $event);
        $assignment = $this->resolveAssignment($user, $event, $compCode);

        if (! $assignment || ! $assignment->competition) {
            return [
                'user' => $user,
                'activeEvent' => $event,
                'assignment' => null,
                'competition' => null,
                'criteria' => [],
                'teamsByGender' => ['putra' => [], 'putri' => []],
                'windowOpen' => false,
                'windowInfo' => [
                    'state' => 'belum_mulai',
                    'can_input' => false,
                    'badge_label' => 'Belum Ditugaskan',
                    'banner_title' => 'Belum Ada Penugasan Lomba',
                    'banner_message' => 'Hubungi Admin IT untuk penugasan mata lomba.',
                ],
                'windowEndIso' => null,
                'initialTab' => 'putra',
                'stats' => ['total' => 0, 'submitted' => 0, 'draft' => 0, 'locked_late' => 0],
                'adminCompOptions' => [],
                'assignedCompetitions' => [],
                'panelJudges' => [],
                'panelJudgesCount' => 0,
                'personalAnalytics' => [
                    'avg_score' => null,
                    'max_score' => null,
                    'min_score' => null,
                    'putra_submitted' => 0,
                    'putra_total' => 0,
                    'putri_submitted' => 0,
                    'putri_total' => 0,
                    'with_photo_count' => 0,
                    'with_signature_count' => 0,
                    'present_checkin_count' => 0,
                ],
                'formUrls' => [],
                'posReady' => false,
                'scoringScheme' => 'skema_1_langsung',
                'officialSheet' => ['uploaded' => false, 'filename' => null, 'uploaded_at' => null, 'view_url' => null],
                'updatedAt' => now('Asia/Jakarta')->format('H:i:s').' WIB',
            ];
        }

        $comp = $assignment->competition;
        $criteria = $comp->rubricCriteria->sortBy('sort_order')->values();

        $teams = $this->activeScoringTeams($event);
        $panelAssignments = $comp->judgeAssignments()->orderBy('judge_index')->get();

        $allScores = Score::with('items')
            ->where('competition_id', $comp->id)
            ->get();

        $scoresByAssignment = $allScores->groupBy('judge_assignment_id');
        $myScores = ($scoresByAssignment->get($assignment->id) ?? collect())->keyBy('team_id');

        $checkinsByTeam = CompetitionCheckin::where('competition_id', $comp->id)
            ->where('status', 'hadir')
            ->get()
            ->groupBy('team_id');

        $windowInfo = $this->statusJendelaNilai($comp);
        $windowOpen = $windowInfo['can_input'];
        $windowEndAt = $comp->scoringWindowEndAt();

        $effectiveDeadline = ($comp->extended_until && $comp->extended_until->isFuture())
            ? $comp->extended_until
            : $windowEndAt;

        $totalTeams = $teams->count();
        $isPastDeadline = ($comp->status === 'eskalasi_telat' || $comp->isScoringDeadlinePassed())
            && ! ($comp->extended_until && $comp->extended_until->isFuture());

        $panelJudges = [];
        foreach ($panelAssignments as $ja) {
            $jaScores = $scoresByAssignment->get($ja->id) ?? collect();
            $jaSubmitted = $jaScores->whereIn('status', ['submitted', 'overridden'])->count();

            $panelJudges[] = [
                'assignment_id' => $ja->id,
                'judge_index' => (int) $ja->judge_index,
                'initial' => 'Juri '.$ja->judge_index,
                'label' => 'Juri '.$ja->judge_index,
                'is_me' => $ja->id === $assignment->id,
                'submitted_count' => $jaSubmitted,
                'total_teams' => $totalTeams,
                'official_sheet_uploaded' => ! empty($ja->official_sheet_path),
                'official_sheet_uploaded_at' => $ja->official_sheet_uploaded_at
                    ? $ja->official_sheet_uploaded_at->timezone('Asia/Jakarta')->format('H:i').' WIB'
                    : null,
            ];
        }

        $scoreLookup = [];
        foreach ($allScores as $sc) {
            $scoreLookup[$sc->team_id][$sc->judge_assignment_id] = $sc;
        }

        $teamsByGender = ['putra' => [], 'putri' => []];
        $submittedCount = 0;
        $draftCount = 0;
        $lockedLateCount = 0;

        foreach ($teams as $t) {
            $score = $myScores->get($t->id);
            $status = $score?->status ?? 'pending';

            if ($isPastDeadline && ! in_array($status, ['submitted', 'overridden'], true)) {
                $status = 'locked_late';
            }

            if (in_array($status, ['submitted', 'overridden'], true)) {
                $submittedCount++;
            } elseif ($status === 'draft') {
                $draftCount++;
            } elseif ($status === 'locked_late') {
                $lockedLateCount++;
            }

            $itemValues = [];
            foreach ($criteria as $crit) {
                $existingItem = $score?->items->firstWhere('rubric_criteria_id', $crit->id);
                $itemValues[$crit->id] = $existingItem ? (float) $existingItem->raw_value : '';
            }

            $checkinCount = ($checkinsByTeam->get($t->id) ?? collect())->count();

            $peerStatuses = [];
            foreach ($panelAssignments as $ja) {
                $jaScore = $scoreLookup[$t->id][$ja->id] ?? null;
                $jaStatus = $jaScore?->status ?? 'pending';
                if ($isPastDeadline && ! in_array($jaStatus, ['submitted', 'overridden'], true)) {
                    $jaStatus = 'locked_late';
                }
                $isMe = $ja->id === $assignment->id;

                $peerStatuses[] = [
                    'judge_index' => (int) $ja->judge_index,
                    'initial' => 'Juri '.$ja->judge_index,
                    'is_me' => $isMe,
                    'status' => $jaStatus,
                    'weighted_total' => $isMe && $jaScore?->weighted_total !== null
                        ? (float) $jaScore->weighted_total
                        : null,
                ];
            }

            $teamsByGender[$t->gender][] = [
                'team_id' => $t->id,
                'code' => $t->code,
                'display_name' => $this->formatTeamDisplayName($t),
                'gender' => $t->gender,
                'checkin_count' => $checkinCount,
                'status' => $status,
                'weighted_total' => $score?->weighted_total !== null ? (float) $score->weighted_total : null,
                'penalty_points' => (float) ($score?->penalty_points ?? 0),
                'penalty_reason' => $score?->penalty_reason,
                'is_disqualified' => (bool) ($score?->is_disqualified ?? false),
                'notes' => $score?->notes,
                'submitted_at' => $score?->submitted_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y · H:i').($score?->submitted_at ? ' WIB' : ''),
                'has_photo' => ! empty($score?->form_photo_path),
                'photo_url' => ! empty($score?->form_photo_path) ? route('dokumen.foto.skor', $score->id) : null,
                'has_signature' => ! empty($score?->signature_data),
                'item_values' => $itemValues,
                'peer_statuses' => $peerStatuses,
            ];
        }

        $initialTab = $tabQuery === 'putri' ? 'putri' : 'putra';

        $allRows = collect($teamsByGender['putra'])->merge($teamsByGender['putri']);
        $submittedRows = $allRows->filter(fn ($r) => in_array($r['status'], ['submitted', 'overridden'], true) && $r['weighted_total'] !== null);
        $submittedValues = $submittedRows->pluck('weighted_total')->map(fn ($v) => (float) $v);

        $personalAnalytics = [
            'avg_score' => $submittedValues->isNotEmpty() ? round($submittedValues->avg(), 2) : null,
            'max_score' => $submittedValues->isNotEmpty() ? round($submittedValues->max(), 2) : null,
            'min_score' => $submittedValues->isNotEmpty() ? round($submittedValues->min(), 2) : null,
            'putra_submitted' => collect($teamsByGender['putra'])->whereIn('status', ['submitted', 'overridden'])->count(),
            'putra_total' => count($teamsByGender['putra']),
            'putri_submitted' => collect($teamsByGender['putri'])->whereIn('status', ['submitted', 'overridden'])->count(),
            'putri_total' => count($teamsByGender['putri']),
            'with_photo_count' => $allRows->where('has_photo', true)->count(),
            'with_signature_count' => $allRows->where('has_signature', true)->count(),
            'present_checkin_count' => $allRows->where('checkin_count', '>', 0)->count(),
        ];

        $formUrls = [
            'rekap' => route('cetak.form_juri', ['competition' => $comp->id, 'skema' => 'rekap']),
            'kartu' => route('cetak.form_juri', ['competition' => $comp->id, 'skema' => 'kartu']),
            'pdf' => route('cetak.form_juri_pdf', $comp->id),
            'rekap_juri' => route('cetak.rekap_juri', $comp->id),
        ];

        $adminCompOptions = $user->role === 'admin_it'
            ? Competition::where('event_id', $event->id)->orderBy('day_number')->orderBy('code')->get(['code', 'name', 'status'])
            : collect();

        $assignedCompetitions = $assignments->map(fn (JudgeAssignment $ja) => [
            'id' => $ja->competition->id,
            'code' => $ja->competition->code,
            'name' => $ja->competition->name,
            'day_number' => (int) $ja->competition->day_number,
            'judge_initial' => 'Juri '.$ja->judge_index,
        ])->values()->all();

        return [
            'user' => $user,
            'activeEvent' => $event,
            'assignment' => $assignment,
            'competition' => $comp,
            'criteria' => $criteria->map(fn ($c) => [
                'id' => $c->id,
                'name' => $c->name,
                'description' => $c->description,
                'min_score' => (float) $c->min_score,
                'max_score' => (float) $c->max_score,
                'weight' => (float) $c->weight,
            ])->values()->all(),
            'teamsByGender' => $teamsByGender,
            'windowOpen' => $windowOpen,
            'windowInfo' => $windowInfo,
            'windowEndIso' => $effectiveDeadline?->toIso8601String(),
            'initialTab' => $initialTab,
            'stats' => [
                'total' => $totalTeams,
                'submitted' => $submittedCount,
                'draft' => $draftCount,
                'locked_late' => $lockedLateCount,
            ],
            'adminCompOptions' => $adminCompOptions,
            'assignedCompetitions' => $assignedCompetitions,
            'panelJudges' => $panelJudges,
            'panelJudgesCount' => count($panelJudges),
            'personalAnalytics' => $personalAnalytics,
            'formUrls' => $formUrls,
            'posReady' => (bool) session('juri_pos_ready_'.$comp->id, false),
            'scoringScheme' => $assignment->scoring_scheme ?? 'skema_1_langsung',
            'officialSheet' => [
                'uploaded' => ! empty($assignment->official_sheet_path),
                'filename' => $assignment->official_sheet_original_name,
                'uploaded_at' => $assignment->official_sheet_uploaded_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y · H:i').($assignment->official_sheet_uploaded_at ? ' WIB' : ''),
                'view_url' => ! empty($assignment->official_sheet_path) ? route('dokumen.juri.berkas_asli', $assignment->id) : null,
            ],
            'updatedAt' => now('Asia/Jakarta')->format('H:i:s').' WIB',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function buildDataReguForJuri(Event $event): array
    {
        $teams = Team::with([
            'kwarcab',
            'participants' => fn ($q) => $q->where('stage1_status', '!=', 'diganti_cadangan')->orderBy('slot_number'),
        ])
            ->where('event_id', $event->id)
            ->where(function ($q) {
                $q->whereNotNull('order_number')
                    ->orWhereIn('registration_status', ['tahap_1_sah', 'tahap_2_sah', 'terkunci', 'tahap_1_revisi'])
                    ->orWhereHas('kwarcab', fn ($kq) => $kq->where('is_dummy_showcase', true));
            })
            ->orderBy('gender')
            ->orderBy('code')
            ->get();

        $teamsByGender = ['putra' => [], 'putri' => []];

        foreach ($teams as $team) {
            $participants = $team->participants->map(function ($p) {
                $initials = collect(explode(' ', trim((string) $p->full_name)))
                    ->filter()
                    ->take(2)
                    ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
                    ->implode('') ?: 'PS';

                return [
                    'id' => $p->id,
                    'slot_number' => (int) $p->slot_number,
                    'slot_label' => $p->slot_label ?: ('Anggota '.$p->slot_number),
                    'is_reserve' => (bool) ($p->is_reserve || $p->slot_number > 8),
                    'is_pinru' => (bool) ($p->is_pinru || $p->slot_number === 1),
                    'full_name' => $p->full_name,
                    'participant_number' => $p->participant_number,
                    'sku_level' => $p->sku_level ?: 'Rakit',
                    'stage1_status' => $p->stage1_status,
                    'initials' => $initials,
                ];
            })->values()->all();

            $intiCount = collect($participants)->where('is_reserve', false)->count();
            $cadanganCount = collect($participants)->where('is_reserve', true)->count();

            $statusLabel = match ($team->registration_status) {
                'tahap_2_sah' => 'Sah Lapangan',
                'tahap_1_sah' => 'Sah Administrasi',
                'terkunci' => 'Menunggu Verifikasi',
                'tahap_1_revisi' => 'Perbaikan Berkas',
                default => 'Draft',
            };

            $teamsByGender[$team->gender][] = [
                'id' => $team->id,
                'code' => $team->code,
                'display_name' => $this->formatTeamDisplayName($team),
                'gender' => $team->gender,
                'order_number' => $team->order_number,
                'registration_status' => $team->registration_status,
                'status_label' => $statusLabel,
                'inti_count' => $intiCount,
                'cadangan_count' => $cadanganCount,
                'total_participants' => count($participants),
                'participants' => $participants,
            ];
        }

        return [
            'activeEvent' => $event,
            'teamsByGender' => $teamsByGender,
            'stats' => [
                'total_teams' => count($teamsByGender['putra']) + count($teamsByGender['putri']),
                'putra_teams' => count($teamsByGender['putra']),
                'putri_teams' => count($teamsByGender['putri']),
                'total_participants' => collect($teamsByGender['putra'])->merge($teamsByGender['putri'])->sum('total_participants'),
            ],
        ];
    }

    public function kunciTerlambat(JudgeAssignment $assignment, Competition $comp, Team $team, Event $event, User $actor): void
    {
        Score::updateOrCreate(
            [
                'competition_id' => $comp->id,
                'team_id' => $team->id,
                'judge_assignment_id' => $assignment->id,
            ],
            [
                'status' => 'locked_late',
                'notes' => 'Form terkunci otomatis oleh server karena melewati batas tenggat penilaian.',
            ]
        );

        if ($comp->isScoringDeadlinePassed() && in_array($comp->status, ['berlangsung', 'input_nilai'], true)) {
            $comp->update(['status' => 'eskalasi_telat']);
        }
        $this->papanSkorService->invalidateCache($event->id);

        $this->logAktivitasService->catatLog(
            'juri_telat_input',
            $assignment->initial_label.' melewati batas jendela input pada '.$comp->code.' ('.$team->code.'). Form terkunci otomatis.',
            'error',
            Competition::class,
            $comp->id,
            ['competition_code' => $comp->code, 'team_code' => $team->code],
            $actor
        );

        $this->notifikasiSistemService->kirimKeKwarda(
            'penilaian',
            'Form Juri Terkunci Telat · '.$comp->code,
            $assignment->initial_label.' melewati jendela waktu input untuk Kode Regu '.$team->code.' pada '.$comp->name.'.',
            route('panitia.monitoring.index', ['tab' => 'lomba'], false),
            $actor
        );
    }

    /**
     * @param  Collection<int, RubricCriterion>  $criteria
     * @param  array<string, mixed>  $validated
     */
    public function simpanNilai(
        JudgeAssignment $assignment,
        Competition $comp,
        Team $team,
        Event $event,
        $criteria,
        ?Score $existing,
        array $validated,
        string $mode,
        bool $isDisqualified,
        ?UploadedFile $formPhoto,
        User $actor
    ): void {
        $penaltyPoints = (float) ($validated['penalty_points'] ?? 0);
        $penaltyReason = trim((string) ($validated['penalty_reason'] ?? ''));

        $rawSum = 0.0;
        $weightedSum = 0.0;
        $totalWeight = 0.0;

        foreach ($criteria as $crit) {
            $val = (float) $validated['scores'][$crit->id];
            $rawSum += $val;
            $weightedSum += $val * (float) $crit->weight;
            $totalWeight += (float) $crit->weight;
        }

        $rawAvg = $criteria->count() > 0 ? round($rawSum / $criteria->count(), 2) : 0.0;
        $weightedTotal = $totalWeight > 0 ? round($weightedSum / $totalWeight, 2) : $rawAvg;

        $photoPath = $existing?->form_photo_path;
        if ($formPhoto) {
            $photoPath = $formPhoto->store('penilaian/'.$comp->code, 'local');
        }

        $oldValues = $existing?->items()->pluck('raw_value', 'rubric_criteria_id')->toArray();
        $oldTotal = $existing?->weighted_total;

        $score = Score::updateOrCreate(
            [
                'competition_id' => $comp->id,
                'team_id' => $team->id,
                'judge_assignment_id' => $assignment->id,
            ],
            [
                'raw_total' => $rawAvg,
                'weighted_total' => $weightedTotal,
                'penalty_points' => $penaltyPoints,
                'penalty_reason' => $penaltyReason ?: null,
                'is_disqualified' => $isDisqualified,
                'form_photo_path' => $photoPath,
                'signature_data' => ($validated['signature_data'] ?? null) ?: $existing?->signature_data,
                'notes' => ($validated['notes'] ?? null) ?: null,
                'status' => $mode === 'submit' ? 'submitted' : 'draft',
                'submitted_at' => $mode === 'submit' ? now() : null,
            ]
        );

        $newValues = [];
        foreach ($criteria as $crit) {
            $val = (float) $validated['scores'][$crit->id];
            $newValues[$crit->id] = $val;
            ScoreItem::updateOrCreate(
                [
                    'score_id' => $score->id,
                    'rubric_criteria_id' => $crit->id,
                ],
                [
                    'raw_value' => $val,
                ]
            );
        }

        if ($mode === 'submit') {
            ScoreRevision::create([
                'score_id' => $score->id,
                'competition_id' => $comp->id,
                'team_id' => $team->id,
                'judge_assignment_id' => $assignment->id,
                'changed_by' => $actor->id,
                'action_type' => 'submit',
                'old_values' => $oldValues ?: null,
                'new_values' => $newValues,
                'old_total' => $oldTotal,
                'new_total' => $weightedTotal,
                'reason' => $penaltyReason ?: ($validated['notes'] ?? 'Penguncian final Dewan Juri'),
            ]);
        }

        $this->papanSkorService->invalidateCache($event->id);

        $this->logAktivitasService->catatLog(
            $mode === 'submit' ? 'juri_submit_nilai' : 'juri_simpan_draft',
            $assignment->initial_label.($mode === 'submit' ? ' mengunci final nilai ' : ' menyimpan draft nilai ').'Kode Regu '.$team->code.' pada '.$comp->code.' ('.$comp->name.').',
            'berhasil',
            Competition::class,
            $comp->id,
            [
                'competition_code' => $comp->code,
                'team_code' => $team->code,
                'judge_initial' => $assignment->initial_label,
                'weighted_total' => $weightedTotal,
            ],
            $actor
        );

        if ($mode === 'submit') {
            $this->notifikasiSistemService->kirimKeKwarda(
                'penilaian',
                'Input Nilai '.$comp->code.' · '.$assignment->initial_label,
                $assignment->initial_label.' ('.$actor->name.') telah mengunci final nilai Kode Regu '.$team->code.' pada '.$comp->name.'.',
                route('panitia.monitoring.index', ['tab' => 'lomba'], false),
                $actor
            );

            $activeTeamsCount = Team::where('event_id', $event->id)
                ->where(function ($q) {
                    $q->whereNotNull('order_number')
                        ->orWhereIn('registration_status', ['tahap_1_sah', 'tahap_2_sah', 'terkunci', 'tahap_1_revisi'])
                        ->orWhereHas('kwarcab', fn ($kq) => $kq->where('is_dummy_showcase', true));
                })
                ->count();
            $needed = $comp->judgeAssignments()->count() * $activeTeamsCount;
            $done = Score::where('competition_id', $comp->id)->whereIn('status', ['submitted', 'overridden'])->count();
            if ($needed > 0 && $done >= $needed) {
                $comp->update(['status' => 'selesai']);
                $this->papanSkorService->invalidateCache($event->id);
            }
        }
    }

    public function pilihSkema(JudgeAssignment $assignment, string $scheme, User $actor): string
    {
        $assignment->update(['scoring_scheme' => $scheme]);
        $comp = $assignment->competition;
        $label = $scheme === 'skema_2_pasca_lomba'
            ? 'Skema 2 (Input Pasca-Lomba + Berkas Akhir)'
            : 'Skema 1 (Input Langsung di Pos + Dokumen Fisik)';

        $this->logAktivitasService->catatLog(
            'juri_pilih_skema',
            $assignment->initial_label.' memilih '.$label.' pada '.$comp->code.' ('.$comp->name.').',
            'berhasil',
            Competition::class,
            $comp->id,
            ['competition_code' => $comp->code, 'scoring_scheme' => $scheme],
            $actor
        );

        return $label;
    }

    /**
     * @return array{score_id: int, photo_url: string}
     */
    public function unggahFotoLembar(JudgeAssignment $assignment, Competition $comp, Team $team, UploadedFile $file, User $actor): array
    {
        $storedPath = $file->store('penilaian/'.$comp->code, 'local');

        $existing = Score::where('competition_id', $comp->id)
            ->where('team_id', $team->id)
            ->where('judge_assignment_id', $assignment->id)
            ->first();

        if ($existing) {
            if ($existing->form_photo_path && Storage::disk('local')->exists($existing->form_photo_path)) {
                Storage::disk('local')->delete($existing->form_photo_path);
            }
            $existing->update(['form_photo_path' => $storedPath]);
            $score = $existing;
        } else {
            $score = Score::create([
                'competition_id' => $comp->id,
                'team_id' => $team->id,
                'judge_assignment_id' => $assignment->id,
                'form_photo_path' => $storedPath,
                'status' => 'draft',
            ]);
        }

        $this->logAktivitasService->catatLog(
            'juri_unggah_foto_lembar',
            $assignment->initial_label.' mengunggah foto berkas Kode Regu '.$team->code.' pada '.$comp->code.' ('.$comp->name.').',
            'berhasil',
            Competition::class,
            $comp->id,
            ['competition_code' => $comp->code, 'team_code' => $team->code],
            $actor
        );

        return [
            'score_id' => $score->id,
            'photo_url' => route('dokumen.foto.skor', $score->id),
        ];
    }

    public function unggahBerkasAsli(JudgeAssignment $assignment, UploadedFile $file, ?string $scheme, User $actor): void
    {
        $comp = $assignment->competition;
        $storedPath = $file->store('penilaian/arsip-resmi/'.$comp->code, 'local');

        if ($assignment->official_sheet_path && Storage::disk('local')->exists($assignment->official_sheet_path)) {
            Storage::disk('local')->delete($assignment->official_sheet_path);
        }

        $assignment->update([
            'scoring_scheme' => $scheme ?? ($assignment->scoring_scheme ?? 'skema_1_langsung'),
            'official_sheet_path' => $storedPath,
            'official_sheet_original_name' => $file->getClientOriginalName(),
            'official_sheet_mime' => $file->getMimeType(),
            'official_sheet_uploaded_at' => now(),
        ]);

        $msg = $assignment->initial_label.' ('.$actor->name.') mengunggah berkas penilaian asli (bukti arsip & hukum) pada '.$comp->code.' ('.$comp->name.').';

        $this->logAktivitasService->catatLog(
            'juri_unggah_berkas_asli',
            $msg,
            'berhasil',
            Competition::class,
            $comp->id,
            ['competition_code' => $comp->code, 'filename' => $file->getClientOriginalName()],
            $actor
        );

        $this->notifikasiSistemService->kirimKeKwarda(
            'penilaian',
            'Berkas Penilaian Asli Diunggah · '.$comp->code,
            $msg,
            route('kwarda.penilaian.index', ['lomba' => $comp->code], false),
            $actor
        );
    }

    public function konfirmasiKesiapan(JudgeAssignment $assignment, User $actor): void
    {
        $comp = $assignment->competition;
        session(['juri_pos_ready_'.$comp->id => true]);

        $msg = $assignment->initial_label.' ('.$actor->name.') menandatangani Pakta Integritas dan siap bertugas di Pos '.$comp->location_post.' ('.$comp->code.').';

        $this->logAktivitasService->catatLog(
            'juri_siap_pos',
            $msg,
            'berhasil',
            Competition::class,
            $comp->id,
            ['competition_code' => $comp->code, 'judge_initial' => $assignment->initial_label],
            $actor
        );

        $this->notifikasiSistemService->kirimKeKwarda(
            'penilaian',
            'Kesiapan Pos Dewan Juri · '.$comp->code,
            $msg,
            route('panitia.monitoring.index', ['tab' => 'lomba'], false),
            $actor
        );
    }
}
