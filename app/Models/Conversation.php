<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Conversation extends Model
{
    protected $fillable = [
        'property_id', 'owner_id', 'renter_id',
        'firestore_path', 'last_message_at',
        'last_message_preview', 'owner_unread_count', 'renter_unread_count',
    ];

    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
            'owner_unread_count' => 'integer',
            'renter_unread_count' => 'integer',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function renter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'renter_id');
    }

    public static function findOrCreateFor(Property $property, User $renter): self
    {
        return self::firstOrCreate(
            ['property_id' => $property->id, 'renter_id' => $renter->id],
            [
                'owner_id' => $property->owner_id,
                'firestore_path' => 'conversations/'.$property->id.'-'.$renter->id,
            ],
        );
    }
}
