<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Team extends Model
{
    protected $fillable = [
        'event_id',
        'kwarcab_id',
        'gender',
        'code',
        'name',
        'school_name',
        'school_gudep_number',
        'order_number',
        'participant_number_prefix',
        'camp_plot',
        'accommodation_block',
        'simt_number',
        'simp_number',
        'registration_status',
        'arrival_status',
        'arrived_at',
        'locked_at',
        'kit_received_at',
        'kit_handed_by',
        'kit_receiver_name',
        'kit_items',
        'emergency_contact_name',
        'emergency_contact_phone',
        'health_notes',
        'is_unlocked_for_revision',
    ];

    protected function casts(): array
    {
        return [
            'locked_at' => 'datetime',
            'arrived_at' => 'datetime',
            'kit_received_at' => 'datetime',
            'kit_items' => 'array',
            'is_unlocked_for_revision' => 'boolean',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function kwarcab(): BelongsTo
    {
        return $this->belongsTo(Kwarcab::class);
    }

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class)->orderBy('slot_number');
    }

    public function advisor(): HasOne
    {
        return $this->hasOne(TeamAdvisor::class);
    }

    public function appeals(): HasMany
    {
        return $this->hasMany(RegistrationAppeal::class)->latest();
    }

    public function kitHandedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kit_handed_by');
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function scores(): HasMany
    {
        return $this->hasMany(Score::class);
    }

    public function officialResults(): HasMany
    {
        return $this->hasMany(OfficialResult::class)->orderBy('competition_id');
    }
}
