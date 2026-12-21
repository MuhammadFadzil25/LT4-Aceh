<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScoreItem extends Model
{
    protected $fillable = [
        'score_id',
        'rubric_criteria_id',
        'raw_value',
    ];

    protected function casts(): array
    {
        return [
            'raw_value' => 'float',
        ];
    }

    public function score(): BelongsTo
    {
        return $this->belongsTo(Score::class);
    }

    public function criterion(): BelongsTo
    {
        return $this->belongsTo(RubricCriterion::class, 'rubric_criteria_id');
    }
}
