<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistrationFormField extends Model
{
    protected $fillable = [
        'scope',
        'field_key',
        'label',
        'placeholder',
        'is_required',
        'is_visible',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_required' => 'boolean',
            'is_visible' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
