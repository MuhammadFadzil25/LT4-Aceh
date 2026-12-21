<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Score extends Model
{
    protected $fillable = [
        'competition_id',
        'team_id',
        'judge_assignment_id',
        'raw_total',
        'weighted_total',
        'penalty_points',
        'penalty_reason',
        'is_disqualified',
        'form_photo_path',
        'signature_data',
        'notes',
        'status',
        'submitted_at',
        'overridden_by',
    ];

    protected function casts(): array
    {
        return [
            'raw_total' => 'float',
            'weighted_total' => 'float',
            'penalty_points' => 'float',
            'is_disqualified' => 'boolean',
            'submitted_at' => 'datetime',
        ];
    }

    public function competition(): BelongsTo
    {
        return $this->belongsTo(Competition::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function judgeAssignment(): BelongsTo
    {
        return $this->belongsTo(JudgeAssignment::class);
    }

    public function overriddenBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'overridden_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ScoreItem::class);
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(ScoreRevision::class)->latest();
    }
}
