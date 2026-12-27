<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Participant extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'team_id',
        'slot_number',
        'slot_type',
        'is_pinru',
        'slot_label',
        'participant_number',
        'full_name',
        'birth_date',
        'birth_place',
        'school_class',
        'gudep_number',
        'nisn',
        'bpjs_number',
        'photo_path',
        'kta_number',
        'sku_level',
        'health_notes',
        'stage1_status',
        'stage2_status',
        'replaced_from_id',
        'replacement_letter_number',
        'is_emergency_replacement',
    ];

    protected function casts(): array
    {
        return [
            'is_pinru' => 'boolean',
            'birth_date' => 'date',
            'is_emergency_replacement' => 'boolean',
        ];
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function replacedFrom(): BelongsTo
    {
        return $this->belongsTo(self::class, 'replaced_from_id');
    }
}
