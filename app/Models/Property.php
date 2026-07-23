<?php

namespace App\Models;

use App\Support\Geohash;
use Database\Factories\PropertyFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Property extends Model
{
    /** @use HasFactory<PropertyFactory> */
    use HasFactory;

    public const MAX_PER_USER = 2;
    public const LISTING_TTL_DAYS = 60;

    public const TYPES = [
        'house' => 'House',
        'apartment' => 'Apartment',
        'flat' => 'Flat',
        'room' => 'Single Room',
        'guesthouse' => 'Guesthouse',
        'commercial' => 'Commercial',
    ];

    public const FURNISHING = [
        'unfurnished' => 'Unfurnished',
        'semi_furnished' => 'Semi-furnished',
        'furnished' => 'Fully furnished',
    ];

    public const AVAILABLE_FOR = [
        'family' => 'Family',
        'bachelor' => 'Bachelors',
        'anyone' => 'Anyone',
        'students' => 'Students',
        'company' => 'Company / Office',
    ];

    protected $fillable = [
        'owner_id', 'slug', 'title', 'description',
        'property_type', 'listing_type',
        'rent_npr', 'deposit_npr',
        'bedrooms', 'bathrooms', 'parking_count', 'area_sqft',
        'furnishing', 'available_for', 'available_from',
        'address_line', 'locality', 'city', 'district',
        'latitude', 'longitude', 'geohash',
        'status', 'published_at', 'expires_at', 'is_featured',
        'posted_on_behalf', 'original_phone', 'claimed_at',
    ];

    protected function casts(): array
    {
        return [
            'rent_npr' => 'integer',
            'deposit_npr' => 'integer',
            'bedrooms' => 'integer',
            'bathrooms' => 'integer',
            'parking_count' => 'integer',
            'area_sqft' => 'integer',
            'latitude' => 'float',
            'longitude' => 'float',
            'available_from' => 'date',
            'published_at' => 'datetime',
            'expires_at' => 'datetime',
            'is_featured' => 'boolean',
            'posted_on_behalf' => 'boolean',
            'claimed_at' => 'datetime',
            'view_count' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $property): void {
            $property->slug ??= self::uniqueSlug($property->title);
        });

        static::saving(function (self $property): void {
            if ($property->latitude && $property->longitude) {
                $property->geohash = Geohash::encode(
                    (float) $property->latitude,
                    (float) $property->longitude,
                );
            }
            $becamePublished = $property->status === 'published' && $property->isDirty('status');
            if ($becamePublished && !$property->expires_at) {
                $property->expires_at = now()->addDays(self::LISTING_TTL_DAYS);
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(PropertyPhoto::class)->orderBy('sort_order');
    }

    public function amenities(): BelongsToMany
    {
        return $this->belongsToMany(Amenity::class, 'property_amenity')->orderBy('sort_order');
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function reveals(): HasMany
    {
        return $this->hasMany(ContactReveal::class);
    }

    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(PropertyReport::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')->whereNotNull('published_at');
    }

    /**
     * Public-facing scope: published, not expired, not shadow-banned.
     * Use anywhere unauthenticated renters see a listing.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where(function (Builder $q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            });
    }

    public function scopeExpired(Builder $query): Builder
    {
        return $query
            ->where('status', 'published')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now());
    }

    public function scopeForRent(Builder $query): Builder
    {
        return $query->where('listing_type', 'rent');
    }

    /**
     * Map bounding-box filter. Uses plain lat/lng range — portable across MySQL,
     * MariaDB, Postgres and SQLite. With the (latitude, longitude) index this is
     * fast enough for hundreds of thousands of rows.
     */
    public function scopeWithinBounds(Builder $query, float $south, float $west, float $north, float $east): Builder
    {
        return $query
            ->whereBetween('latitude', [$south, $north])
            ->whereBetween('longitude', [$west, $east]);
    }

    /**
     * Distance filter using the Haversine formula. Returns rows within $meters
     * of (lat, lng), ordered nearest-first. Portable raw SQL — no spatial type
     * required. Earth radius in metres: 6_371_000.
     */
    public function scopeNearby(Builder $query, float $lat, float $lng, int $meters): Builder
    {
        $haversine = '(6371000 * 2 * ASIN(SQRT('
            .'POWER(SIN(RADIANS(? - latitude) / 2), 2) '
            .'+ COS(RADIANS(?)) * COS(RADIANS(latitude)) '
            .'* POWER(SIN(RADIANS(? - longitude) / 2), 2)'
            .')))';

        return $query
            ->whereRaw($haversine.' <= ?', [$lat, $lat, $lng, $meters])
            ->orderByRaw($haversine, [$lat, $lat, $lng]);
    }

    public function scopePropertyTypes(Builder $query, array $types): Builder
    {
        return $query->whereIn('property_type', $types);
    }

    public function scopeRentBetween(Builder $query, ?int $min, ?int $max): Builder
    {
        return $query
            ->when($min, fn ($q) => $q->where('rent_npr', '>=', $min))
            ->when($max, fn ($q) => $q->where('rent_npr', '<=', $max));
    }

    public function scopeBedroomsAtLeast(Builder $query, int $count): Builder
    {
        return $query->where('bedrooms', '>=', $count);
    }

    public function scopeHasAmenities(Builder $query, array $amenitySlugs): Builder
    {
        foreach ($amenitySlugs as $slug) {
            $query->whereHas('amenities', fn ($q) => $q->where('slug', $slug));
        }
        return $query;
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (!$term) {
            return $query;
        }
        $like = '%'.strtolower(str_replace(['%', '_'], ['\%', '\_'], $term)).'%';
        return $query->where(function (Builder $q) use ($like) {
            $q->whereRaw('LOWER(title) LIKE ?', [$like])
              ->orWhereRaw('LOWER(locality) LIKE ?', [$like])
              ->orWhereRaw('LOWER(address_line) LIKE ?', [$like])
              ->orWhereRaw('LOWER(city) LIKE ?', [$like]);
        });
    }

    public function coverPhotoUrl(): ?string
    {
        $photo = $this->photos->firstWhere('is_cover', true) ?? $this->photos->first();
        return $photo?->url();
    }

    public function formattedRent(): string
    {
        return 'Rs. '.number_format($this->rent_npr).'/mo';
    }

    public function shortAddress(): string
    {
        return trim("{$this->locality}, {$this->city}", ', ');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->property_type] ?? ucfirst($this->property_type);
    }

    public function isFavoritedBy(?User $user): bool
    {
        if (!$user) {
            return false;
        }
        return $this->favoritedBy()->whereKey($user->id)->exists();
    }

    public function isRevealedTo(?User $user): bool
    {
        if (!$user) {
            return false;
        }
        return $this->reveals()->where('user_id', $user->id)->exists();
    }

    public function canSeeOwnerContact(?User $user): bool
    {
        if (!$user) {
            return false;
        }
        if ($user->id === $this->owner_id) {
            return true;
        }
        if ($this->isRevealedTo($user)) {
            return true;
        }
        return $this->bids()
            ->where('renter_id', $user->id)
            ->where('status', 'accepted')
            ->exists();
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function isUnclaimed(): bool
    {
        return $this->posted_on_behalf && !$this->claimed_at;
    }

    public function isUnderReview(): bool
    {
        return $this->status === 'under_review';
    }

    public function daysUntilExpiry(): ?int
    {
        if (!$this->expires_at) {
            return null;
        }
        return max(0, (int) ceil(now()->diffInDays($this->expires_at, false)));
    }

    public function renew(): void
    {
        $this->fill([
            'expires_at' => now()->addDays(self::LISTING_TTL_DAYS),
            'status' => in_array($this->status, ['expired', 'under_review'], true) ? 'published' : $this->status,
        ])->save();
    }

    public static function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'listing';
        $slug = $base;
        $i = 2;
        while (static::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }
        return $slug;
    }
}
