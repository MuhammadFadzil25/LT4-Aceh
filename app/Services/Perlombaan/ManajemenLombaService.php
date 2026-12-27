<?php

namespace App\Services\Perlombaan;

use App\Models\Competition;
use App\Models\Event;
use App\Models\JudgeAssignment;
use App\Models\RubricCriterion;
use App\Models\User;
use App\Services\Notifikasi\LogAktivitasService;
use Illuminate\Support\Str;

class ManajemenLombaService
{
    public function __construct(
        private readonly PapanSkorService $papanSkorService,
        private readonly LogAktivitasService $logAktivitasService,
    ) {}

    /**
     * @return array<int, array<string, mixed>>
     */
    public function mappedCompetitions(Event $event): array
    {
        $jadwalService = app(JadwalLombaService::class);

        return Competition::with(['rubricCriteria', 'judgeAssignments.user'])
            ->withCount(['scores as scored_teams_count' => fn ($q) => $q->whereIn('status', ['submitted', 'overridden'])])
            ->where('event_id', $event->id)
            ->orderByRaw('CASE WHEN day_number IS NULL THEN 1 ELSE 0 END')
            ->orderBy('day_number')
            ->orderBy('start_at')
            ->orderBy('code')
            ->get()
            ->map(function (Competition $c) use ($jadwalService) {
                $effectiveStatus = $jadwalService->resolveEffectiveStatus($c->status, $c->start_at, $c->end_at, 'lomba');

                return [
                    'id' => $c->id,
                    'code' => $c->code,
                    'name' => $c->name,
                    'day_number' => $c->day_number !== null ? (int) $c->day_number : null,
                    'category' => $c->category,
                    'date_label' => $c->start_at
                        ? $c->start_at->copy()->timezone('Asia/Jakarta')->translatedFormat('j F Y')
                        : ($c->day_number ? 'Hari '.$c->day_number : 'Jadwal menyusul'),
                    'location_post' => $c->location_post ?: '',
                    'pic_name' => $c->pic_name,
                    'pic_phone' => $c->pic_phone,
                    'start_time' => $c->start_at?->copy()->timezone('Asia/Jakarta')->format('H:i') ?? '',
                    'end_time' => $c->end_at?->copy()->timezone('Asia/Jakarta')->format('H:i') ?? '',
                    'scoring_window_minutes' => $c->scoring_window_minutes,
                    'status' => $effectiveStatus,
                    'is_embargoed' => (bool) $c->is_embargoed,
                    'scored_teams_count' => (int) ($c->scored_teams_count ?? 0),
                    'description' => $c->description,
                    'instructions' => $c->instructions,
                    'assigned_judges_count' => $c->assigned_judges_count,
                    'criteria' => $c->rubricCriteria->map(fn ($r) => [
                        'id' => $r->id,
                        'name' => $r->name,
                        'description' => $r->description,
                        'min_score' => $r->min_score,
                        'max_score' => $r->max_score,
                        'weight_percent' => (int) round($r->weight * 100),
                    ])->values()->all(),
                    'judges' => $c->judgeAssignments->map(fn ($ja) => [
                        'index' => $ja->judge_index,
                        'label' => $ja->initial_label,
                        'user_id' => $ja->user_id,
                        'user_name' => $ja->user?->name ?? '-',
                    ])->values()->all(),
                ];
            })
            ->values()
            ->all();
    }

    public function nextCompetitionCode(int $eventId): string
    {
        $existingCodes = Competition::withTrashed()
            ->where('event_id', $eventId)
            ->pluck('code');

        $maxNum = 0;
        foreach ($existingCodes as $existing) {
            if (preg_match('/(\d+)$/', (string) $existing, $m)) {
                $maxNum = max($maxNum, (int) $m[1]);
            }
        }

        return str_pad((string) ($maxNum + 1), 2, '0', STR_PAD_LEFT);
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    public function simpanLomba(Event $event, array $validated, User $actor, string $logAction = 'tambah_lomba', string $actorPrefix = 'Tim Kwarda'): Competition
    {
        $code = $this->nextCompetitionCode($event->id);
        $dayNumber = ! empty($validated['day_number']) ? (int) $validated['day_number'] : null;
        $startTime = ($validated['start_time'] ?? null) ?: null;
        $endTime = ($validated['end_time'] ?? null) ?: null;

        $startAt = null;
        $endAt = null;
        if ($dayNumber !== null && $startTime && $endTime && $event->start_date) {
            $dayDate = $event->start_date->copy()->timezone('Asia/Jakarta')->startOfDay()->addDays($dayNumber - 1);
            [$sh, $sm] = explode(':', $startTime);
            [$eh, $em] = explode(':', $endTime);
            $startAt = $dayDate->copy()->setTime((int) $sh, (int) $sm);
            $endAt = $dayDate->copy()->setTime((int) $eh, (int) $em);
        }

        $effectiveStatus = app(JadwalLombaService::class)->resolveEffectiveStatus('terjadwal', $startAt, $endAt, 'lomba');

        $competition = Competition::create([
            'event_id' => $event->id,
            'code' => $code,
            'name' => $validated['name'],
            'slug' => Str::slug($code.'-'.$validated['name']).'-'.Str::lower(Str::random(4)),
            'day_number' => $dayNumber,
            'category' => ($validated['category'] ?? null) ?: 'Umum',
            'location_post' => ($validated['location_post'] ?? null) ?: null,
            'pic_name' => ($validated['pic_name'] ?? null) ?: null,
            'pic_phone' => ($validated['pic_phone'] ?? null) ?: null,
            'start_at' => $startAt,
            'end_at' => $endAt,
            'scoring_window_minutes' => (int) (($validated['scoring_window_minutes'] ?? null) ?: 45),
            'min_judges' => 3,
            'max_judges' => 5,
            'assigned_judges_count' => 0,
            'status' => $effectiveStatus,
            'description' => ($validated['description'] ?? null) ?: 'Mata lomba resmi LT-IV Aceh.',
            'instructions' => ($validated['instructions'] ?? null) ?: 'Regu hadir 15 menit sebelum lomba dimulai.',
            'required_docs' => ['Kartu Tanda Regu'],
        ]);

        foreach ([
            ['name' => 'Ketepatan Teknik & Prosedur', 'min' => 60, 'max' => 100, 'weight' => 0.40],
            ['name' => 'Kecepatan & Ketuntasan', 'min' => 55, 'max' => 100, 'weight' => 0.30],
            ['name' => 'Kekompakan & Disiplin Regu', 'min' => 60, 'max' => 100, 'weight' => 0.30],
        ] as $idx => $crit) {
            RubricCriterion::create([
                'competition_id' => $competition->id,
                'name' => $crit['name'],
                'description' => 'Indikator penilaian '.$competition->name,
                'min_score' => $crit['min'],
                'max_score' => $crit['max'],
                'weight' => $crit['weight'],
                'sort_order' => $idx + 1,
            ]);
        }

        $this->papanSkorService->invalidateCache($event->id);

        $this->logAktivitasService->catatLog(
            $logAction,
            $actorPrefix.' menambahkan mata lomba '.$competition->code.' · '.$competition->name.'.',
            'berhasil',
            Competition::class,
            $competition->id,
            actor: $actor
        );

        return $competition;
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    public function perbaruiLomba(Event $event, Competition $competition, array $validated, User $actor, string $logAction = 'ubah_lomba', string $actorPrefix = 'Tim Kwarda'): void
    {
        $dayNumber = array_key_exists('day_number', $validated)
            ? (! empty($validated['day_number']) ? (int) $validated['day_number'] : null)
            : $competition->day_number;

        $startTime = ($validated['start_time'] ?? null) ?: null;
        $endTime = ($validated['end_time'] ?? null) ?: null;

        $startAt = null;
        $endAt = null;
        if ($dayNumber !== null && $startTime && $endTime && $event->start_date) {
            $dayDate = $event->start_date->copy()->timezone('Asia/Jakarta')->startOfDay()->addDays($dayNumber - 1);
            [$sh, $sm] = explode(':', $startTime);
            [$eh, $em] = explode(':', $endTime);
            $startAt = $dayDate->copy()->setTime((int) $sh, (int) $sm);
            $endAt = $dayDate->copy()->setTime((int) $eh, (int) $em);
        }

        $effectiveStatus = ! empty($validated['status'])
            ? $validated['status']
            : app(JadwalLombaService::class)->resolveEffectiveStatus($competition->status === 'selesai' ? 'selesai' : 'terjadwal', $startAt, $endAt, 'lomba');

        $competition->update([
            'code' => ! empty($validated['code']) ? strtoupper($validated['code']) : $competition->code,
            'name' => $validated['name'],
            'day_number' => $dayNumber,
            'category' => ($validated['category'] ?? null) ?: $competition->category,
            'location_post' => array_key_exists('location_post', $validated) ? (($validated['location_post'] ?? null) ?: null) : $competition->location_post,
            'pic_name' => ($validated['pic_name'] ?? null) ?: null,
            'pic_phone' => ($validated['pic_phone'] ?? null) ?: null,
            'start_at' => $startAt,
            'end_at' => $endAt,
            'scoring_window_minutes' => (int) (($validated['scoring_window_minutes'] ?? null) ?: $competition->scoring_window_minutes),
            'status' => $effectiveStatus,
            'description' => $validated['description'] ?? $competition->description,
            'instructions' => $validated['instructions'] ?? $competition->instructions,
        ]);

        $this->papanSkorService->invalidateCache($event->id);

        $this->logAktivitasService->catatLog(
            $logAction,
            $actorPrefix.' memperbarui lomba '.$competition->code.' · '.$competition->name.'.',
            'berhasil',
            Competition::class,
            $competition->id,
            actor: $actor
        );
    }

    public function hapusLomba(Competition $competition, User $actor, string $logAction = 'hapus_lomba', string $actorPrefix = 'Tim Kwarda'): string
    {
        $title = $competition->code.' · '.$competition->name;
        $eventId = $competition->event_id;
        $competition->delete();

        $this->papanSkorService->invalidateCache($eventId);

        $this->logAktivitasService->catatLog(
            $logAction,
            $actorPrefix.' menghapus mata lomba '.$title.'.',
            actor: $actor
        );

        return $title;
    }

    /**
     * @param  array{name: string, description?: string|null, min_score: int|float, max_score: int|float, weight_percent: int}  $validated
     */
    public function simpanRubrik(Competition $competition, array $validated, User $actor, string $logAction = 'tambah_rubrik', string $actorPrefix = 'Tim Kwarda'): RubricCriterion
    {
        $nextOrder = ((int) $competition->rubricCriteria()->max('sort_order')) + 1;

        $criterion = RubricCriterion::create([
            'competition_id' => $competition->id,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'min_score' => $validated['min_score'],
            'max_score' => $validated['max_score'],
            'weight' => round($validated['weight_percent'] / 100, 2),
            'sort_order' => $nextOrder,
        ]);

        $this->papanSkorService->invalidateCache($competition->event_id);

        $this->logAktivitasService->catatLog(
            $logAction,
            $actorPrefix.' menambahkan indikator "'.$criterion->name.'" pada lomba '.$competition->code.'.',
            'berhasil',
            Competition::class,
            $competition->id,
            actor: $actor
        );

        return $criterion;
    }

    /**
     * @param  array{name: string, description?: string|null, min_score: int|float, max_score: int|float, weight_percent: int}  $validated
     */
    public function perbaruiRubrik(Competition $competition, RubricCriterion $criterion, array $validated, User $actor, string $logAction = 'ubah_rubrik', string $actorPrefix = 'Tim Kwarda'): RubricCriterion
    {
        $criterion->update([
            'name' => $validated['name'],
            'description' => array_key_exists('description', $validated) ? ($validated['description'] ?: null) : $criterion->description,
            'min_score' => $validated['min_score'],
            'max_score' => $validated['max_score'],
            'weight' => round($validated['weight_percent'] / 100, 2),
        ]);

        $this->papanSkorService->invalidateCache($competition->event_id);

        $this->logAktivitasService->catatLog(
            $logAction,
            $actorPrefix.' memperbarui indikator "'.$criterion->name.'" pada lomba '.$competition->code.'.',
            'berhasil',
            Competition::class,
            $competition->id,
            actor: $actor
        );

        return $criterion;
    }

    public function hapusRubrik(Competition $competition, RubricCriterion $criterion, User $actor, string $logAction = 'hapus_rubrik', string $actorPrefix = 'Tim Kwarda'): string
    {
        $name = $criterion->name;
        $criterion->delete();

        $this->papanSkorService->invalidateCache($competition->event_id);

        $this->logAktivitasService->catatLog(
            $logAction,
            $actorPrefix.' menghapus indikator "'.$name.'" pada lomba '.$competition->code.'.',
            'berhasil',
            Competition::class,
            $competition->id,
            actor: $actor
        );

        return $name;
    }

    /**
     * @param  array<int, int>  $userIds
     * @return array{ok: bool, error?: string, count?: int}
     */
    public function sinkronJuri(Competition $competition, array $userIds, User $actor, string $logAction = 'atur_juri', string $actorPrefix = 'Tim Kwarda'): array
    {
        $userIds = array_values(array_map('intval', array_filter($userIds, fn ($id) => $id !== null && $id !== '' && (int) $id > 0)));
        $targetCount = count($userIds);

        if (count(array_unique($userIds)) !== $targetCount) {
            return [
                'ok' => false,
                'error' => 'Akun juri yang sama tidak boleh menempati lebih dari satu slot pada mata lomba yang sama.',
            ];
        }

        foreach ($userIds as $idx => $userId) {
            $judgeIndex = $idx + 1;
            $existing = JudgeAssignment::where('competition_id', $competition->id)
                ->where('judge_index', $judgeIndex)
                ->first();

            if ($existing) {
                $existing->update([
                    'user_id' => $userId,
                    'initial_label' => 'Juri '.$judgeIndex,
                ]);
            } else {
                JudgeAssignment::create([
                    'competition_id' => $competition->id,
                    'user_id' => $userId,
                    'judge_index' => $judgeIndex,
                    'initial_label' => 'Juri '.$judgeIndex,
                ]);
            }
        }

        $extraAssignments = JudgeAssignment::where('competition_id', $competition->id)
            ->where('judge_index', '>', $targetCount)
            ->get();

        foreach ($extraAssignments as $extra) {
            if (! $extra->scores()->exists()) {
                $extra->delete();
            }
        }

        $actualCount = JudgeAssignment::where('competition_id', $competition->id)->count();
        $competition->update(['assigned_judges_count' => $actualCount]);

        $this->papanSkorService->invalidateCache($competition->event_id);

        $this->logAktivitasService->catatLog(
            $logAction,
            $actorPrefix.' menetapkan '.$actualCount.' dewan juri pada lomba '.$competition->code.' · '.$competition->name.'.',
            'berhasil',
            Competition::class,
            $competition->id,
            actor: $actor
        );

        return ['ok' => true, 'count' => $actualCount];
    }
}
