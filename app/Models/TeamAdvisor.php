<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class TeamAdvisor extends Model
{
    protected $fillable = [
        'team_id',
        'full_name',
        'nta_number',
        'phone',
        'school_name',
        'qualification',
        'bpjs_number',
        'photo_path',
        'stage1_status',
        'stage2_status',
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }
}
