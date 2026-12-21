<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KwardaNotification extends Model
{
    protected $fillable = [
        'category',
        'target_role',
        'kwarcab_id',
        'title',
        'message',
        'target_url',
        'actor_user_id',
        'actor_name',
        'actor_role',
        'is_read',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
        ];
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_user_id');
    }

    public function kwarcab(): BelongsTo
    {
        return $this->belongsTo(Kwarcab::class);
    }

    public function scopeUntukKwarda(Builder $query): Builder
    {
        return $query->where('target_role', 'kwarda');
    }

    public function scopeUntukKwarcab(Builder $query, int $kwarcabId): Builder
    {
        return $query->where('target_role', 'kwarcab')->where('kwarcab_id', $kwarcabId);
    }
}
