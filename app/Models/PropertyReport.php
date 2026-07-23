<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyReport extends Model
{
    public const REASONS = [
        'broker_pretending' => 'Broker pretending to be the owner',
        'fake_listing' => 'Fake or non-existent property',
        'photos_misleading' => 'Photos are misleading or stolen',
        'price_misleading' => 'Price differs from what owner asks',
        'already_rented' => 'Already rented out',
        'spam' => 'Spam / inappropriate content',
        'other' => 'Other',
    ];

    public const SHADOW_BAN_THRESHOLD = 3;

    protected $fillable = [
        'property_id', 'reporter_id',
        'reason', 'message',
        'status', 'resolved_by', 'resolved_at',
    ];

    protected function casts(): array
    {
        return ['resolved_at' => 'datetime'];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function reasonLabel(): string
    {
        return self::REASONS[$this->reason] ?? ucfirst(str_replace('_', ' ', $this->reason));
    }
}
