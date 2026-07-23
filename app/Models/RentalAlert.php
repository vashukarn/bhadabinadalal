<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RentalAlert extends Model
{
    protected $fillable = [
        'user_id', 'email', 'phone',
        'locality_slug', 'locality_label',
        'max_rent_npr', 'min_bedrooms',
        'status', 'ip_address', 'notified_at',
    ];

    protected function casts(): array
    {
        return [
            'max_rent_npr' => 'integer',
            'min_bedrooms' => 'integer',
            'notified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
