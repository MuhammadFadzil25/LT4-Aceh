<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Document extends Model
{
    protected $fillable = [
        'documentable_type',
        'documentable_id',
        'doc_type',
        'doc_label',
        'file_path',
        'original_filename',
        'mime_type',
        'file_size_bytes',
        'uploaded_by',
        'uploaded_at',
        'revision_count',
        'stage1_status',
        'stage1_note',
        'stage2_status',
        'stage2_note',
        'verified_by',
        'verified_at',
        'stage2_verified_by',
        'stage2_verified_at',
    ];

    protected function casts(): array
    {
        return [
            'uploaded_at' => 'datetime',
            'verified_at' => 'datetime',
            'stage2_verified_at' => 'datetime',
        ];
    }

    public function documentable(): MorphTo
    {
        return $this->morphTo();
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function stage2Verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'stage2_verified_by');
    }
}
