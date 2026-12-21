<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class EventSchedule extends Model
{
    use SoftDeletes;

    public const CATEGORIES = [
        'Administrasi',
        'Protokoler',
        'Camp & Tapak',
        'Giat Rutin',
        'Pentas Seni',
        'Ibadah & ISHOMA',
    ];

    protected $fillable = [
        'event_id',
        'code',
        'title',
        'day_number',
        'category',
        'location_post',
        'pic_name',
        'pic_phone',
        'start_at',
        'end_at',
        'status',
        'description',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
