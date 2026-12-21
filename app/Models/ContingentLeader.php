<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class ContingentLeader extends Model
{
    protected $fillable = [
        'event_id',
        'kwarcab_id',
        'gender',
        'full_name',
        'nta_number',
        'phone',
        'bpjs_number',
        'photo_path',
        'stage1_status',
        'stage2_status',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function kwarcab(): BelongsTo
    {
        return $this->belongsTo(Kwarcab::class);
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }
}
