<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Kwarcab extends Model
{
    protected $fillable = [
        'code',
        'name',
        'region_type',
        'is_dummy_showcase',
        'contact_person',
        'contact_phone',
        'chairperson_name',
        'chairperson_id_number',
        'secretary_name',
        'secretary_id_number',
        'secretariat_address',
        'province',
        'district',
        'office_email',
        'contingent_leader_name',
        'contingent_leader_nta',
        'contingent_leader_phone',
        'contingent_staff_name',
        'contingent_staff_phone',
        'contingent_notes',
    ];

    protected function casts(): array
    {
        return [
            'is_dummy_showcase' => 'boolean',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function teams(): HasMany
    {
        return $this->hasMany(Team::class);
    }

    public function contingentLeaders(): HasMany
    {
        return $this->hasMany(ContingentLeader::class);
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function cleanRegionName(): string
    {
        return trim((string) preg_replace('/^(Kota|Kab\.)\s+/u', '', $this->name ?? '-'));
    }

    public function displayTitle(): string
    {
        return 'Kwarcab '.$this->cleanRegionName();
    }
}
