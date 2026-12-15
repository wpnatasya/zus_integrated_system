<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SignatureCreation extends Model
{
    protected $fillable = [
        'user_id',
        'drink_name',
        'description',
        'base_drink',
        'syrup',
        'milk_option',
        'topping',
        'image',
        'is_approved',
    ];

    protected function casts(): array
    {
        return [
            'is_approved' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
