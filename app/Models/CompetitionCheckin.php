<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompetitionCheckin extends Model
{
    protected $fillable = [
        'competition_id',
        'team_id',
        'participant_id',
        'checked_in_by',
        'checked_in_at',
        'status',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'checked_in_at' => 'datetime',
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

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    public function officer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_in_by');
    }
}
