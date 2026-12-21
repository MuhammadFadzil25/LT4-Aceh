<?php

namespace App\Services\Perlombaan;

use App\Models\Competition;
use App\Models\Event;
use App\Models\JudgeAssignment;
use App\Models\Score;
use App\Models\ScoreItem;
use App\Models\ScoreRevision;
use App\Models\Team;
use App\Models\User;
use App\Services\Notifikasi\LogAktivitasService;
use App\Services\Notifikasi\NotifikasiSistemService;
use Illuminate\Http\UploadedFile;

class EskalasiNilaiService
{
    public function __construct(
        private readonly PapanSkorService $papanSkorService,
        private readonly LogAktivitasService $logAktivitasService,
        private readonly NotifikasiSistemService $notifikasiSistemService,
    ) {}

    public function ubahEmbargo(Competition $competition, User $actor): bool
    {
        $newState = ! (bool) $competition->is_embargoed;
        $competition->update(['is_embargoed' => $newState]);
        $this->papanSkorService->invalidateCache($competition->event_id);

        $labelAksi = $newState ? 'menutup Live Score publik (Mode Malam Penutupan)' : 'membuka kembali Live Score publik';
        $this->logAktivitasService->catatLog(
            'admin_embargo_lomba',
            $actor->name.' '.$labelAksi.' untuk '.$competition->code.' — '.$competition->name.'.',
            'berhasil',
            Competition::class,
            $competition->id,
            actor: $actor
        );

        $this->notifikasiSistemService->kirimKeKwarda(
            'penilaian',
            ($newState ? 'Live Score Ditutup · ' : 'Live Score Dibuka · ').$competition->code,
            $actor->name.' '.$labelAksi.' pada '.$competition->name.'.',
            route('kwarda.penilaian.index', ['lomba' => $competition->code], false),
            $actor
        );

        return $newState;
    }

    public function aturLiveScoreHari(Event $event, int $dayNumber, string $action, User $actor): string
    {
        $hide = $action === 'tutup';

        $affected = Competition::where('event_id', $event->id)
            ->where('day_number', $dayNumber)
            ->update([
                'is_embargoed' => $hide,
                'updated_at' => now(),
            ]);

        $this->papanSkorService->invalidateCache($event->id);

        $msg = $hide
            ? 'Live Score seluruh lomba Hari '.$dayNumber.' ('.$affected.' lomba) berhasil ditutup untuk kejutan Malam Penutupan.'
            : 'Live Score seluruh lomba Hari '.$dayNumber.' ('.$affected.' lomba) kembali ditayangkan secara langsung ke publik.';

        $this->logAktivitasService->catatLog(
            'admin_live_score_hari',
            $actor->name.': '.$msg,
            'berhasil',
            Event::class,
            $event->id,
            ['day_number' => $dayNumber, 'action' => $action, 'affected' => $affected],
            $actor
        );

        $this->notifikasiSistemService->kirimKeKwarda(
            'penilaian',
            ($hide ? 'Mode Malam Penutupan Aktif · Hari ' : 'Live Score Dibuka · Hari ').$dayNumber,
            $msg,
            route('kwarda.penilaian.index', ['hari' => $dayNumber], false),
            $actor
        );

        return $msg;
    }

    public function perpanjangJendela(Competition $competition, int $minutes, ?string $reason, User $actor): void
    {
        $competition->update([
            'extended_until' => now()->addMinutes($minutes),
            'status' => 'input_nilai',
        ]);

        Score::where('competition_id', $competition->id)
            ->where('status', 'locked_late')
            ->update(['status' => 'draft']);

        ScoreRevision::create([
            'competition_id' => $competition->id,
            'changed_by' => $actor->id,
            'action_type' => 'extend_unlock',
            'reason' => $reason ?: ('Perpanjangan jendela input +'.$minutes.' menit oleh Admin IT'),
        ]);

        $this->papanSkorService->invalidateCache($competition->event_id);

        $this->logAktivitasService->catatLog(
            'admin_perpanjang_jendela',
            $actor->name.' memperpanjang jendela input nilai '.$competition->code.' selama '.$minutes.' menit dan membuka kunci form juri telat.',
            'berhasil',
            Competition::class,
            $competition->id,
            actor: $actor
        );
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array{assignment: JudgeAssignment, team: Team}
     */
    public function timpaNilai(Competition $comp, array $validated, ?UploadedFile $evidence, User $actor): array
    {
        $criteria = $comp->rubricCriteria;
        $rawSum = 0.0;
        $weightedSum = 0.0;
        $totalWeight = 0.0;

        foreach ($criteria as $crit) {
            $v = (float) $validated['scores'][$crit->id];
            $rawSum += $v;
            $weightedSum += $v * (float) $crit->weight;
            $totalWeight += (float) $crit->weight;
        }

        $rawAvg = $criteria->count() > 0 ? round($rawSum / $criteria->count(), 2) : 0.0;
        $weightedTotal = $totalWeight > 0 ? round($weightedSum / $totalWeight, 2) : $rawAvg;

        $assignment = JudgeAssignment::findOrFail($validated['judge_assignment_id']);
        $team = Team::findOrFail($validated['team_id']);

        $existingScore = Score::with('items')
            ->where('competition_id', $comp->id)
            ->where('team_id', $team->id)
            ->where('judge_assignment_id', $assignment->id)
            ->first();

        $oldValues = $existingScore
            ? $existingScore->items->mapWithKeys(fn ($it) => [$it->rubric_criteria_id => (float) $it->raw_value])->all()
            : null;
        $oldTotal = $existingScore ? (float) $existingScore->weighted_total : null;

        $evidencePath = $evidence ? $evidence->store('penilaian/override/'.$comp->id, 'local') : null;

        $score = Score::updateOrCreate(
            [
                'competition_id' => $comp->id,
                'team_id' => $team->id,
                'judge_assignment_id' => $assignment->id,
            ],
            [
                'raw_total' => $rawAvg,
                'weighted_total' => $weightedTotal,
                'notes' => 'Override Admin IT: '.$validated['reason'],
                'status' => 'overridden',
                'submitted_at' => now(),
                'overridden_by' => $actor->id,
            ]
        );

        foreach ($criteria as $crit) {
            ScoreItem::updateOrCreate(
                ['score_id' => $score->id, 'rubric_criteria_id' => $crit->id],
                ['raw_value' => (float) $validated['scores'][$crit->id]]
            );
        }

        ScoreRevision::create([
            'score_id' => $score->id,
            'competition_id' => $comp->id,
            'team_id' => $team->id,
            'judge_assignment_id' => $assignment->id,
            'changed_by' => $actor->id,
            'action_type' => 'override',
            'old_values' => $oldValues,
            'new_values' => collect($validated['scores'])->map(fn ($v) => (float) $v)->all(),
            'old_total' => $oldTotal,
            'new_total' => $weightedTotal,
            'reason' => $validated['reason'],
            'evidence_path' => $evidencePath,
        ]);

        $this->papanSkorService->invalidateCache($comp->event_id);

        $this->logAktivitasService->catatLog(
            'admin_override_nilai',
            $actor->name.' menginput/override nilai '.$assignment->initial_label.' pada '.$comp->code.' ('.$team->code.'): '.$validated['reason'],
            'berhasil',
            Score::class,
            $score->id,
            actor: $actor
        );

        return ['assignment' => $assignment, 'team' => $team];
    }
}
