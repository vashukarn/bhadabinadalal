<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bid extends Model
{
    public const STATUSES = [
        'pending' => 'Awaiting owner',
        'accepted' => 'Accepted',
        'rejected' => 'Rejected',
        'countered' => 'Counter-offer',
        'withdrawn' => 'Withdrawn',
    ];

    protected $fillable = [
        'property_id', 'renter_id',
        'proposed_rent_npr', 'proposed_move_in', 'message',
        'status', 'counter_amount', 'counter_message', 'decided_at',
    ];

    protected function casts(): array
    {
        return [
            'proposed_rent_npr' => 'integer',
            'counter_amount' => 'integer',
            'proposed_move_in' => 'date',
            'decided_at' => 'datetime',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function renter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'renter_id');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereIn('status', ['pending', 'countered']);
    }

    public function isOpen(): bool
    {
        return in_array($this->status, ['pending', 'countered'], true);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }
}
