<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IntakeCapture extends Model
{
    protected $fillable = [
        'payload_text', 'source_url', 'source_kind',
        'captured_by_email', 'processed_at', 'property_id',
    ];

    protected function casts(): array
    {
        return ['processed_at' => 'datetime'];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
