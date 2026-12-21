<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Competition extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'event_id',
        'code',
        'name',
        'slug',
        'day_number',
        'category',
        'location_post',
        'pic_name',
        'pic_phone',
        'start_at',
        'end_at',
        'scoring_window_minutes',
        'min_judges',
        'max_judges',
        'assigned_judges_count',
        'status',
        'description',
        'instructions',
        'required_docs',
        'is_featured',
        'is_embargoed',
        'extended_until',
    ];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'extended_until' => 'datetime',
            'required_docs' => 'array',
            'is_featured' => 'boolean',
            'is_embargoed' => 'boolean',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function rubricCriteria(): HasMany
    {
        return $this->hasMany(RubricCriterion::class)->orderBy('sort_order');
    }

    public function judgeAssignments(): HasMany
    {
        return $this->hasMany(JudgeAssignment::class)->orderBy('judge_index');
    }

    public function scores(): HasMany
    {
        return $this->hasMany(Score::class);
    }

    public function checkins(): HasMany
    {
        return $this->hasMany(CompetitionCheckin::class);
    }

    public function protests(): HasMany
    {
        return $this->hasMany(ScoreProtest::class)->latest();
    }

    public function newsPosts(): HasMany
    {
        return $this->hasMany(NewsPost::class);
    }

    public function scoringWindowEndAt()
    {
        $baseEnd = $this->end_at?->copy()->addMinutes($this->scoring_window_minutes);
        if ($this->extended_until && (! $baseEnd || $this->extended_until->gt($baseEnd))) {
            return $this->extended_until;
        }

        return $baseEnd;
    }

    public function isScoringDeadlinePassed(): bool
    {
        if ($this->extended_until && $this->extended_until->isFuture()) {
            return false;
        }

        $deadline = $this->scoringWindowEndAt();

        return $deadline ? now()->gt($deadline) : false;
    }
}
