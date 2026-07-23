<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'phone', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function properties(): HasMany
    {
        return $this->hasMany(Property::class, 'owner_id');
    }

    public function favorites(): BelongsToMany
    {
        return $this->belongsToMany(Property::class, 'favorites')->withTimestamps();
    }

    public function reveals(): HasMany
    {
        return $this->hasMany(ContactReveal::class);
    }

    public function bidsMade(): HasMany
    {
        return $this->hasMany(Bid::class, 'renter_id');
    }

    public function conversationsAsRenter(): HasMany
    {
        return $this->hasMany(Conversation::class, 'renter_id');
    }

    public function conversationsAsOwner(): HasMany
    {
        return $this->hasMany(Conversation::class, 'owner_id');
    }

    public function isPhoneVerified(): bool
    {
        return $this->phone_verified_at !== null;
    }

    public function propertyCount(): int
    {
        return $this->properties()->count();
    }

    public function canPostMoreProperties(): bool
    {
        return $this->propertyCount() < Property::MAX_PER_USER;
    }

    public function remainingListingSlots(): int
    {
        return max(0, Property::MAX_PER_USER - $this->propertyCount());
    }

    public function avatarUrl(): string
    {
        if ($this->avatar_path) {
            return asset('storage/'.$this->avatar_path);
        }
        $seed = urlencode($this->name ?: $this->email);
        return "https://api.dicebear.com/9.x/initials/svg?seed={$seed}&backgroundType=gradientLinear";
    }
}
