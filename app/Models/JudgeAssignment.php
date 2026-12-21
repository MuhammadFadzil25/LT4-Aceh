<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JudgeAssignment extends Model
{
    protected $fillable = [
        'competition_id',
        'user_id',
        'judge_index',
        'initial_label',
        'scoring_scheme',
        'official_sheet_path',
        'official_sheet_original_name',
        'official_sheet_mime',
        'official_sheet_uploaded_at',
    ];

    protected function casts(): array
    {
        return [
            'official_sheet_uploaded_at' => 'datetime',
        ];
    }

    public function competition(): BelongsTo
    {
        return $this->belongsTo(Competition::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scores(): HasMany
    {
        return $this->hasMany(Score::class);
    }
}
