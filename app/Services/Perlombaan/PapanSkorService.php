<?php

namespace App\Services\Perlombaan;

use App\Models\Competition;
use App\Models\Event;
use App\Models\Score;
use App\Models\ScoreRevision;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class PapanSkorService
{
    public const RANKING_RULES = [
        'medal_points' => [
            'Juara 1 (Emas)' => 3,
            'Juara 2 (Perak)' => 2,
            'Juara 3 (Perunggu)' => 1,
        ],
        'competition_tie_breakers' => [
            '1. Nilai akhir terbobot tertinggi setelah dikurangi penalti.',
            '2. Nilai rata-rata indikator rubrik dengan bobot tertinggi secara berurutan.',
            '3. Total poin penalti lebih kecil.',
            '4. Jika tetap persis sama, diberikan Peringkat Bersama (Shared Rank, mis. #1, #1, #3).',
        ],
        'overall_tie_breakers' => [
            '1. Jumlah Emas (Juara 1) terbanyak -> Perak -> Perunggu.',
            '2. Rata-rata nilai akhir dari seluruh mata lomba yang telah final.',
            '3. Jika tetap persis sama, diberikan Peringkat Bersama (Shared Rank).',
        ],
        'dq_and_pending_policy' => 'Regu berstatus Diskualifikasi (DQ) tidak memperoleh peringkat maupun medali. Mata lomba yang belum dituntaskan oleh seluruh Dewan Juri (100% submitted) belum dihitung ke klasemen umum.',
        'overall_eligibility' => 'Klasemen umum Putra dan Putri dihitung terpisah berdasarkan akumulasi medali dan rata-rata nilai dari seluruh mata lomba resmi yang selesai dinilai dan tidak dalam status embargo.',
    ];

    public function scoreboardCacheKey(int $eventId, bool $forPublic): string
    {
        return 'lt4:scoreboard:'.$eventId.':'.($forPublic ? 'public' : 'internal');
    }

    public function invalidateCache(int $eventId): void
    {
        Cache::forget($this->scoreboardCacheKey($eventId, true));
        Cache::forget($this->scoreboardCacheKey($eventId, false));
        Cache::forget('lt4:scoreboard:version:'.$eventId);
    }

    public function scoreboardVersion(Event $event): string
    {
        return Cache::remember('lt4:scoreboard:version:'.$event->id, 30, function () use ($event) {
            $maxScoreUpdated = Score::whereHas('competition', fn ($q) => $q->where('event_id', $event->id))
                ->max('updated_at');
            $maxRevisionId = ScoreRevision::whereHas('competition', fn ($q) => $q->where('event_id', $event->id))
                ->max('id');
            $maxCompUpdated = Competition::where('event_id', $event->id)->max('updated_at');
            $embargoCount = Competition::where('event_id', $event->id)->where('is_embargoed', true)->count();
            $maxTeamUpdated = Team::where('event_id', $event->id)->max('updated_at');

            return sha1(implode('|', [
                (string) $event->id,
                (string) $maxScoreUpdated,
                (string) $maxRevisionId,
                (string) $maxCompUpdated,
                (string) $embargoCount,
                (string) $maxTeamUpdated,
            ]));
        });
    }

    public function daftarJuri(): array
    {
        return User::where('role', 'juri')
            ->with(['judgeAssignments.competition'])
            ->orderBy('name')
            ->get()
            ->map(function (User $j) {
                $assignments = $j->judgeAssignments
                    ->filter(fn ($ja) => $ja->competition !== null)
                    ->sortBy(fn ($ja) => sprintf('%02d-%s', $ja->competition->day_number ?? 99, $ja->competition->code ?? 'ZZZ'))
                    ->values();
                $primaryAssignment = $assignments->first();
                $assignedCompetitions = $assignments->map(fn ($ja) => [
                    'id' => $ja->competition_id,
                    'code' => $ja->competition?->code,
                    'name' => $ja->competition?->name,
                    'label' => $ja->initial_label,
                ])->values()->all();

                return [
                    'id' => $j->id,
                    'name' => $j->name,
                    'email' => $j->email,
                    'phone' => $j->phone,
                    'identity_number' => $j->identity_number,
                    'position' => $j->position,
                    'unit_name' => $j->unit_name,
                    'is_active' => $j->is_active,
                    'assigned_competition_id' => $primaryAssignment?->competition_id,
                    'assigned_competition_code' => $primaryAssignment?->competition?->code,
                    'assigned_competition_name' => $primaryAssignment?->competition?->name,
                    'assigned_judge_label' => $primaryAssignment?->initial_label,
                    'assigned_competitions' => $assignedCompetitions,
                    'assigned_competitions_summary' => $assignments->isNotEmpty()
                        ? $assignments->map(fn ($ja) => $ja->competition?->code)->filter()->implode(', ')
                        : null,
                ];
            })
            ->values()
            ->all();
    }

    public function buildForEvent(Event $event, bool $forPublic = true): array
    {
        return Cache::remember($this->scoreboardCacheKey($event->id, $forPublic), 120, function () use ($event, $forPublic) {
            return $this->computeForEvent($event, $forPublic);
        });
    }

    private function computeForEvent(Event $event, bool $forPublic = true): array
    {
        $teams = Team::with('kwarcab')
            ->where('event_id', $event->id)
            ->orderBy('order_number')
            ->orderBy('id')
            ->get();

        $competitions = Competition::with([
            'rubricCriteria',
            'judgeAssignments.user',
            'scores.items',
            'checkins',
            'newsPosts',
        ])
            ->where('event_id', $event->id)
            ->orderBy('day_number')
            ->orderBy('start_at')
            ->orderBy('id')
            ->get();

        $showcaseTeams = $teams->filter(fn (Team $t) => $t->order_number !== null || $t->kwarcab?->is_dummy_showcase)
            ->values();

        if ($showcaseTeams->isEmpty()) {
            $showcaseTeams = $teams;
        }

        $jadwalService = app(JadwalLombaService::class);
        $result = [];

        foreach ($competitions as $comp) {
            $judges = $comp->judgeAssignments
                ->sortBy('judge_index')
                ->values()
                ->map(fn ($ja) => [
                    'id' => $ja->id,
                    'user_id' => $forPublic ? null : $ja->user_id,
                    'index' => $ja->judge_index,
                    'label' => $ja->initial_label,
                    'name' => $forPublic ? null : $ja->user?->name,
                    'has_official_sheet' => ! $forPublic && ! empty($ja->official_sheet_path),
                ])
                ->all();

            $criteria = $comp->rubricCriteria
                ->sortBy('sort_order')
                ->values()
                ->map(fn ($c) => [
                    'id' => $c->id,
                    'name' => $c->name,
                    'description' => $c->description,
                    'min_score' => $c->min_score,
                    'max_score' => $c->max_score,
                    'weight' => $c->weight,
                ])
                ->all();

            $scoresByTeamJudge = $comp->scores->groupBy(fn ($s) => $s->team_id.'_'.$s->judge_assignment_id);
            $maskEmbargo = $forPublic && (bool) $comp->is_embargoed;

            $standings = [
                'putra' => $this->buildGenderStandings($showcaseTeams->where('gender', 'putra'), $judges, $criteria, $scoresByTeamJudge, $maskEmbargo, $forPublic),
                'putri' => $this->buildGenderStandings($showcaseTeams->where('gender', 'putri'), $judges, $criteria, $scoresByTeamJudge, $maskEmbargo, $forPublic),
            ];

            $windowEnd = $comp->scoringWindowEndAt();

            $result[] = [
                'id' => $comp->id,
                'code' => $comp->code,
                'name' => $comp->name,
                'slug' => $comp->slug,
                'day_number' => $comp->day_number,
                'category' => $comp->category,
                'location_post' => $comp->location_post,
                'start_time' => $comp->start_at?->format('H:i'),
                'end_time' => $comp->end_at?->format('H:i'),
                'window_end_time' => $windowEnd?->format('H:i'),
                'day_date_label' => $comp->start_at?->translatedFormat('d M Y'),
                'scoring_window_minutes' => $comp->scoring_window_minutes,
                'assigned_judges_count' => $comp->assigned_judges_count,
                'status' => $comp->status,
                'effective_status' => $jadwalService->resolveEffectiveStatus($comp->status, $comp->start_at, $comp->end_at, 'lomba'),
                'is_embargoed' => (bool) $comp->is_embargoed,
                'extended_until' => $comp->extended_until?->timezone('Asia/Jakarta')->translatedFormat('d M · H:i').($comp->extended_until ? ' WIB' : ''),
                'checkins_count' => $comp->checkins->where('status', 'hadir')->count(),
                'description' => $comp->description,
                'instructions' => $comp->instructions,
                'required_docs' => $comp->required_docs ?? [],
                'is_featured' => $comp->is_featured,
                'judges' => $judges,
                'criteria' => $criteria,
                'standings' => $standings,
                'news_count' => $comp->newsPosts->count(),
                'related_news' => $comp->newsPosts->map(fn ($n) => [
                    'id' => $n->id,
                    'title' => $n->title,
                    'category' => $n->category,
                    'excerpt' => $n->excerpt,
                    'published_label' => $n->published_at?->diffForHumans(),
                ])->values()->all(),
            ];
        }

        return $result;
    }

    private function buildGenderStandings($teams, array $judges, array $criteria, $scoresByTeamJudge, bool $maskEmbargo, bool $forPublic = true): array
    {
        $rows = [];
        $criteriaMap = collect($criteria)->keyBy('id');
        $criterionIds = collect($criteria)->pluck('id')->all();

        foreach ($teams as $team) {
            $judgeCells = [];
            $submittedScores = [];
            $hasLateLock = false;
            $hasDisqualified = false;
            $totalPenalty = 0.0;
            $criterionSums = [];
            $criterionCounts = [];

            foreach ($criterionIds as $cid) {
                $criterionSums[$cid] = 0.0;
                $criterionCounts[$cid] = 0;
            }

            foreach ($judges as $judge) {
                $score = $scoresByTeamJudge->get($team->id.'_'.$judge['id'])?->first();

                if (! $score) {
                    $judgeCells[] = [
                        'judge_assignment_id' => $forPublic ? null : $judge['id'],
                        'judge_index' => $judge['index'],
                        'label' => $judge['label'],
                        'name' => $forPublic ? null : ($judge['name'] ?? null),
                        'score_id' => null,
                        'status' => 'pending',
                        'display' => 'Belum Input',
                        'weighted_total' => null,
                        'penalty_points' => 0,
                        'penalty_reason' => null,
                        'is_disqualified' => false,
                        'has_photo' => false,
                        'photo_url' => null,
                        'signature_data' => null,
                        'submitted_at' => null,
                        'notes' => null,
                        'items' => [],
                    ];

                    continue;
                }

                if ($score->status === 'locked_late') {
                    $hasLateLock = true;
                    $judgeCells[] = [
                        'judge_assignment_id' => $forPublic ? null : $judge['id'],
                        'judge_index' => $judge['index'],
                        'label' => $judge['label'],
                        'name' => $forPublic ? null : ($judge['name'] ?? null),
                        'score_id' => $forPublic ? null : $score->id,
                        'status' => 'locked_late',
                        'display' => 'Terkunci (Telat)',
                        'weighted_total' => null,
                        'penalty_points' => 0,
                        'penalty_reason' => null,
                        'is_disqualified' => false,
                        'has_photo' => false,
                        'photo_url' => null,
                        'signature_data' => null,
                        'submitted_at' => null,
                        'notes' => $score->notes,
                        'items' => [],
                    ];

                    continue;
                }

                if (in_array($score->status, ['submitted', 'overridden'], true)) {
                    $penalty = (float) ($score->penalty_points ?? 0);
                    $isDq = (bool) $score->is_disqualified;
                    if ($isDq) {
                        $hasDisqualified = true;
                    }
                    $totalPenalty += $penalty;

                    $effectiveJudgeScore = $isDq
                        ? 0.0
                        : max(0.0, round((float) $score->weighted_total - $penalty, 2));

                    $submittedScores[] = $effectiveJudgeScore;

                    $items = $score->items->map(function ($it) use ($criteriaMap, &$criterionSums, &$criterionCounts) {
                        $crit = $criteriaMap->get($it->rubric_criteria_id);
                        if (isset($criterionSums[$it->rubric_criteria_id])) {
                            $criterionSums[$it->rubric_criteria_id] += (float) $it->raw_value;
                            $criterionCounts[$it->rubric_criteria_id]++;
                        }

                        return [
                            'criterion_name' => $crit['name'] ?? 'Indikator',
                            'min_score' => $crit['min_score'] ?? 0,
                            'max_score' => $crit['max_score'] ?? 100,
                            'weight' => $crit['weight'] ?? 1,
                            'raw_value' => (float) $it->raw_value,
                        ];
                    })->values()->all();

                    $judgeCells[] = [
                        'judge_assignment_id' => $forPublic ? null : $judge['id'],
                        'judge_index' => $judge['index'],
                        'label' => $judge['label'],
                        'name' => $forPublic ? null : ($judge['name'] ?? null),
                        'score_id' => $forPublic ? null : $score->id,
                        'status' => $score->status,
                        'display' => $maskEmbargo ? 'Dirahasiakan' : ($isDq ? 'DQ' : number_format($effectiveJudgeScore, 2)),
                        'weighted_total' => $maskEmbargo ? null : $effectiveJudgeScore,
                        'penalty_points' => $maskEmbargo ? 0 : $penalty,
                        'penalty_reason' => $maskEmbargo ? null : $score->penalty_reason,
                        'is_disqualified' => $maskEmbargo ? false : $isDq,
                        'has_photo' => ! $forPublic && ! empty($score->form_photo_path),
                        'photo_url' => (! $forPublic && ! empty($score->form_photo_path)) ? route('dokumen.foto.skor', $score->id) : null,
                        'signature_data' => $forPublic ? null : $score->signature_data,
                        'submitted_at' => $score->submitted_at?->timezone('Asia/Jakarta')->format('H:i').($score->submitted_at ? ' WIB' : ''),
                        'notes' => $maskEmbargo ? null : $score->notes,
                        'items' => $maskEmbargo ? [] : $items,
                    ];
                } else {
                    $judgeCells[] = [
                        'judge_assignment_id' => $forPublic ? null : $judge['id'],
                        'judge_index' => $judge['index'],
                        'label' => $judge['label'],
                        'name' => $forPublic ? null : ($judge['name'] ?? null),
                        'score_id' => $forPublic ? null : $score->id,
                        'status' => 'draft',
                        'display' => 'Draft',
                        'weighted_total' => null,
                        'penalty_points' => 0,
                        'penalty_reason' => null,
                        'is_disqualified' => false,
                        'has_photo' => ! $forPublic && ! empty($score->form_photo_path),
                        'photo_url' => (! $forPublic && ! empty($score->form_photo_path)) ? route('dokumen.foto.skor', $score->id) : null,
                        'signature_data' => $forPublic ? null : $score->signature_data,
                        'submitted_at' => null,
                        'notes' => null,
                        'items' => [],
                    ];
                }
            }

            $totalJudges = count($judges);
            $submittedCount = count($submittedScores);
            $allSubmitted = $totalJudges > 0 && $submittedCount === $totalJudges;

            $criterionAverages = [];
            foreach ($criterionIds as $cid) {
                $criterionAverages[] = $criterionCounts[$cid] > 0
                    ? round($criterionSums[$cid] / $criterionCounts[$cid], 2)
                    : 0.0;
            }

            $avgPenalty = $submittedCount > 0 ? round($totalPenalty / $submittedCount, 2) : 0.0;

            $publicFinalScore = ($allSubmitted && ! $maskEmbargo)
                ? ($hasDisqualified ? 0.0 : round(array_sum($submittedScores) / $totalJudges, 2))
                : null;

            $cleanKwarcab = trim((string) preg_replace('/^(Kota|Kab\.)\s+/u', '', $team->kwarcab?->name ?? '-'));
            $genderLabel = $team->gender === 'putra' ? 'Putra' : 'Putri';
            $displayName = trim($cleanKwarcab.' '.$genderLabel);

            $scoreSpread = (! $maskEmbargo && ! $forPublic && count($submittedScores) >= 2)
                ? round(max($submittedScores) - min($submittedScores), 2)
                : 0.0;
            $hasAnomaly = (! $maskEmbargo && ! $forPublic && $scoreSpread >= 15.0);

            $rows[] = [
                'team_id' => $team->id,
                'team_name' => $team->name,
                'display_name' => $displayName,
                'clean_kwarcab' => $cleanKwarcab,
                'gender' => $team->gender,
                'team_code' => $team->code,
                'school_name' => $team->school_name,
                'kwarcab_id' => $team->kwarcab_id,
                'kwarcab_name' => $team->kwarcab?->name ?? '-',
                'order_number' => $team->order_number,
                'camp_plot' => $team->camp_plot,
                'judge_cells' => $judgeCells,
                'submitted_count' => $submittedCount,
                'total_judges' => $totalJudges,
                'all_judges_submitted' => $allSubmitted,
                'has_late_lock' => $hasLateLock,
                'is_disqualified' => $maskEmbargo ? false : $hasDisqualified,
                'total_penalty' => $maskEmbargo ? 0.0 : $avgPenalty,
                'criterion_averages' => $maskEmbargo ? [] : $criterionAverages,
                'tie_breaker_note' => null,
                'public_final_score' => $publicFinalScore,
                'score_spread' => $scoreSpread,
                'has_anomaly' => $hasAnomaly,
                'rank' => null,
                'is_tied' => false,
            ];
        }

        if ($maskEmbargo) {
            usort($rows, fn ($a, $b) => ($a['order_number'] ?? 999) <=> ($b['order_number'] ?? 999));

            return $rows;
        }

        $weightedIndices = collect($criteria)
            ->map(fn ($c, $idx) => ['idx' => $idx, 'weight' => (float) ($c['weight'] ?? 0)])
            ->sortByDesc('weight')
            ->pluck('idx')
            ->values()
            ->all();

        usort($rows, function ($a, $b) use ($weightedIndices) {
            if ($a['all_judges_submitted'] !== $b['all_judges_submitted']) {
                return $a['all_judges_submitted'] ? -1 : 1;
            }
            if ($a['is_disqualified'] !== $b['is_disqualified']) {
                return $a['is_disqualified'] ? 1 : -1;
            }
            if ($a['public_final_score'] !== $b['public_final_score']) {
                return ($b['public_final_score'] ?? -1) <=> ($a['public_final_score'] ?? -1);
            }

            foreach ($weightedIndices as $i) {
                $va = $a['criterion_averages'][$i] ?? 0.0;
                $vb = $b['criterion_averages'][$i] ?? 0.0;
                if ($va !== $vb) {
                    return $vb <=> $va;
                }
            }

            if ($a['total_penalty'] !== $b['total_penalty']) {
                return $a['total_penalty'] <=> $b['total_penalty'];
            }

            return ($a['order_number'] ?? 999) <=> ($b['order_number'] ?? 999);
        });

        $isEligibleRank = fn (array $r): bool => $r['all_judges_submitted'] && $r['public_final_score'] !== null && ! $r['is_disqualified'];
        $sameStandingKey = function (array $a, array $b) use ($weightedIndices): bool {
            if ($a['public_final_score'] !== $b['public_final_score']) {
                return false;
            }
            foreach ($weightedIndices as $i) {
                if (($a['criterion_averages'][$i] ?? 0.0) !== ($b['criterion_averages'][$i] ?? 0.0)) {
                    return false;
                }
            }

            return $a['total_penalty'] === $b['total_penalty'];
        };

        $prevEligible = null;
        $currentRank = 0;
        foreach ($rows as $idx => &$row) {
            $row['is_tied'] = false;
            if (! $isEligibleRank($row)) {
                continue;
            }

            if ($prevEligible !== null && $sameStandingKey($prevEligible, $row)) {
                $row['rank'] = $currentRank;
                $row['is_tied'] = true;
                $rows[$idx - 1]['is_tied'] = true;
                $row['tie_breaker_note'] = 'Nilai & indikator persis sama · Peringkat Bersama';
            } else {
                $currentRank = $idx + 1;
                $row['rank'] = $currentRank;
                if ($prevEligible !== null && $prevEligible['public_final_score'] === $row['public_final_score']) {
                    $row['tie_breaker_note'] = 'Peringkat ditentukan bobot indikator & penalti';
                }
            }
            $prevEligible = $row;
        }
        unset($row);

        return $rows;
    }

    public function buildOverallStandings(Event $event, bool $forPublic = true): array
    {
        $competitions = $this->buildForEvent($event, $forPublic);
        $teams = Team::with('kwarcab')
            ->where('event_id', $event->id)
            ->orderBy('order_number')
            ->orderBy('id')
            ->get();

        $showcaseTeams = $teams->filter(fn (Team $t) => $t->order_number !== null || $t->kwarcab?->is_dummy_showcase)->values();
        if ($showcaseTeams->isEmpty()) {
            $showcaseTeams = $teams;
        }

        $result = ['putra' => [], 'putri' => []];

        foreach (['putra', 'putri'] as $gender) {
            $board = [];
            foreach ($showcaseTeams->where('gender', $gender) as $team) {
                $cleanKwarcab = trim((string) preg_replace('/^(Kota|Kab\.)\s+/u', '', $team->kwarcab?->name ?? '-'));
                $board[$team->id] = [
                    'team_id' => $team->id,
                    'display_name' => $cleanKwarcab.' '.($gender === 'putra' ? 'Putra' : 'Putri'),
                    'kwarcab_title' => 'Kwarcab '.$cleanKwarcab,
                    'team_name' => $team->name,
                    'school_name' => $team->school_name ?: '-',
                    'order_number' => $team->order_number,
                    'gold' => 0,
                    'silver' => 0,
                    'bronze' => 0,
                    'points' => 0,
                    'completed_competitions' => 0,
                    'score_sum' => 0.0,
                    'average_score' => 0.0,
                    'rank' => null,
                    'predicate' => null,
                ];
            }

            foreach ($competitions as $comp) {
                if ($forPublic && $comp['is_embargoed']) {
                    continue;
                }

                foreach ($comp['standings'][$gender] as $row) {
                    $tid = $row['team_id'];
                    if (! isset($board[$tid]) || ! $row['all_judges_submitted'] || $row['public_final_score'] === null) {
                        continue;
                    }

                    $board[$tid]['completed_competitions']++;
                    $board[$tid]['score_sum'] += (float) $row['public_final_score'];

                    if ($row['rank'] === 1) {
                        $board[$tid]['gold']++;
                        $board[$tid]['points'] += 3;
                    } elseif ($row['rank'] === 2) {
                        $board[$tid]['silver']++;
                        $board[$tid]['points'] += 2;
                    } elseif ($row['rank'] === 3) {
                        $board[$tid]['bronze']++;
                        $board[$tid]['points'] += 1;
                    }
                }
            }

            foreach ($board as &$entry) {
                $entry['average_score'] = $entry['completed_competitions'] > 0
                    ? round($entry['score_sum'] / $entry['completed_competitions'], 2)
                    : 0.0;
            }
            unset($entry);

            $list = array_values($board);
            usort($list, function ($a, $b) {
                if ($a['gold'] !== $b['gold']) {
                    return $b['gold'] <=> $a['gold'];
                }
                if ($a['silver'] !== $b['silver']) {
                    return $b['silver'] <=> $a['silver'];
                }
                if ($a['bronze'] !== $b['bronze']) {
                    return $b['bronze'] <=> $a['bronze'];
                }
                if ($a['average_score'] !== $b['average_score']) {
                    return $b['average_score'] <=> $a['average_score'];
                }

                return ($a['order_number'] ?? 999) <=> ($b['order_number'] ?? 999);
            });

            $prevOverall = null;
            $overallRank = 0;
            foreach ($list as $idx => &$entry) {
                $entry['is_tied'] = false;
                if (
                    $prevOverall !== null
                    && $prevOverall['gold'] === $entry['gold']
                    && $prevOverall['silver'] === $entry['silver']
                    && $prevOverall['bronze'] === $entry['bronze']
                    && $prevOverall['average_score'] === $entry['average_score']
                ) {
                    $entry['rank'] = $overallRank;
                    $entry['is_tied'] = true;
                    $list[$idx - 1]['is_tied'] = true;
                } else {
                    $overallRank = $idx + 1;
                    $entry['rank'] = $overallRank;
                }

                $entry['predicate'] = match ($entry['rank']) {
                    1 => 'Regu Berprestasi Tinggi · Menuju LT-V Nasional',
                    2 => 'Regu Berprestasi Baik',
                    3 => 'Regu Berprestasi Cukup',
                    default => 'Peserta Aktif',
                };
                $prevOverall = $entry;
            }
            unset($entry);

            $result[$gender] = $list;
        }

        return [
            'standings' => $result,
            'embargo_count' => collect($competitions)->where('is_embargoed', true)->count(),
            'completed_count' => collect($competitions)->filter(function ($c) {
                $allPa = collect($c['standings']['putra'])->every(fn ($r) => $r['all_judges_submitted']);

                return $allPa && count($c['standings']['putra']) > 0;
            })->count(),
            'total_count' => count($competitions),
        ];
    }
}
