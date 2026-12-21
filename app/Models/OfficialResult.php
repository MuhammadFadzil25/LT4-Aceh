<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OfficialResult extends Model
{
    protected $fillable = [
        'event_id',
        'competition_id',
        'team_id',
        'gender',
        'rank',
        'is_tied',
        'final_score',
        'gold_count',
        'silver_count',
        'bronze_count',
        'points',
        'predicate',
        'verification_code',
        'published_by',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_tied' => 'boolean',
            'final_score' => 'float',
            'published_at' => 'datetime',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function competition(): BelongsTo
    {
        return $this->belongsTo(Competition::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by');
    }
}
