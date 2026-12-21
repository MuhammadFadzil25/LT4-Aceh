<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class RegistrationTemplate extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'event_id',
        'title',
        'category',
        'description',
        'file_path',
        'original_filename',
        'file_size_bytes',
        'is_required',
        'sort_order',
        'is_active',
        'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'is_required' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
