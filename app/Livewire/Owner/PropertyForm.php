<?php

namespace App\Livewire\Owner;

use App\Models\Amenity;
use App\Models\Property;
use App\Models\PropertyPhoto;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class PropertyForm extends Component
{
    use WithFileUploads;

    public ?Property $property = null;
    public bool $isEdit = false;

    public string $title = '';
    public string $description = '';
    public string $property_type = 'apartment';
    public ?int $rent_npr = null;
    public ?int $deposit_npr = null;
    public int $bedrooms = 1;
    public int $bathrooms = 1;
    public int $parking_count = 0;
    public ?int $area_sqft = null;
    public string $furnishing = 'unfurnished';
    public string $available_for = 'family';
    public ?string $available_from = null;
    public string $address_line = '';
    public string $locality = '';
    public string $city = 'Kathmandu';
    public string $district = 'Kathmandu';
    public float $latitude = 27.7172;
    public float $longitude = 85.3240;

    public array $selectedAmenities = [];

    public array $newPhotos = [];
    public array $existingPhotos = [];

    public function mount(?Property $property = null)
    {
        $user = auth()->user();

        if (!$user->isPhoneVerified()) {
            return redirect()->route('phone.verify');
        }

        if ($property && $property->exists) {
            Gate::authorize('update', $property);
            $this->property = $property;
            $this->isEdit = true;
            $this->fillFromProperty($property);
        } else {
            if (!$user->canPostMoreProperties()) {
                return redirect()->route('owner.properties.index')
                    ->with('flash', "You've reached the limit of ".Property::MAX_PER_USER." listings.");
            }
        }
    }

    protected function fillFromProperty(Property $property): void
    {
        $this->fill($property->only([
            'title', 'description', 'property_type', 'rent_npr', 'deposit_npr',
            'bedrooms', 'bathrooms', 'parking_count', 'area_sqft',
            'furnishing', 'available_for', 'address_line', 'locality',
            'city', 'district',
        ]));
        $this->latitude = (float) $property->latitude;
        $this->longitude = (float) $property->longitude;
        $this->available_from = $property->available_from?->format('Y-m-d');
        $this->selectedAmenities = $property->amenities()->pluck('amenities.id')->all();
        $this->existingPhotos = $property->photos->map(fn ($p) => [
            'id' => $p->id,
            'url' => $p->url(),
            'is_cover' => (bool) $p->is_cover,
        ])->all();
    }

    protected function rules(): array
    {
        return [
            'title' => 'required|string|min:8|max:140',
            'description' => 'required|string|min:30|max:4000',
            'property_type' => ['required', Rule::in(array_keys(Property::TYPES))],
            'rent_npr' => 'required|integer|min:1000|max:10000000',
            'deposit_npr' => 'nullable|integer|min:0|max:10000000',
            'bedrooms' => 'required|integer|min:0|max:20',
            'bathrooms' => 'required|integer|min:0|max:20',
            'parking_count' => 'required|integer|min:0|max:20',
            'area_sqft' => 'nullable|integer|min:50|max:100000',
            'furnishing' => ['required', Rule::in(array_keys(Property::FURNISHING))],
            'available_for' => ['required', Rule::in(array_keys(Property::AVAILABLE_FOR))],
            'available_from' => 'nullable|date',
            'address_line' => 'required|string|max:255',
            'locality' => 'required|string|max:120',
            'city' => 'required|string|max:60',
            'district' => 'required|string|max:60',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'selectedAmenities' => 'array',
            'selectedAmenities.*' => 'integer|exists:amenities,id',
            'newPhotos.*' => 'image|max:5120',
        ];
    }

    public function save(string $action = 'publish')
    {
        $user = auth()->user();

        if (!$this->isEdit && !$user->canPostMoreProperties()) {
            session()->flash('flash', "You've reached the limit of ".Property::MAX_PER_USER." listings.");
            return redirect()->route('owner.properties.index');
        }

        foreach (['available_from', 'deposit_npr', 'area_sqft'] as $nullable) {
            if ($this->{$nullable} === '') {
                $this->{$nullable} = null;
            }
        }

        $data = $this->validate();

        $status = $action === 'draft' ? 'draft' : 'published';
        $payload = collect($data)
            ->except(['selectedAmenities', 'newPhotos'])
            ->all();
        $payload['status'] = $status;
        $payload['published_at'] = $status === 'published'
            ? ($this->property?->published_at ?? now())
            : null;

        if ($this->property) {
            $this->property->update($payload);
        } else {
            $payload['owner_id'] = $user->id;
            $this->property = Property::create($payload);
        }

        $this->property->amenities()->sync($this->selectedAmenities);

        $hasher = app(\App\Services\PhotoHasher::class);
        foreach ($this->newPhotos as $i => $photo) {
            $path = $photo->store('property-photos', 'public');
            $localPath = Storage::disk('public')->path($path);
            $phash = file_exists($localPath) ? $hasher->hash($localPath) : null;
            PropertyPhoto::create([
                'property_id' => $this->property->id,
                'path' => $path,
                'phash' => $phash,
                'sort_order' => $this->property->photos()->count() + $i,
                'is_cover' => false,
            ]);
        }

        if (!$this->property->photos()->where('is_cover', true)->exists()) {
            $first = $this->property->photos()->orderBy('sort_order')->first();
            $first?->update(['is_cover' => true]);
        }

        $flaggedReasons = $this->detectDuplicates();
        if ($flaggedReasons) {
            $this->property->forceFill(['status' => 'under_review'])->save();
            session()->flash('flash', 'Listing saved — placed under review because '.implode(' and ', $flaggedReasons).'. Our team will verify within 24 hours.');
        } else {
            session()->flash('flash', $this->isEdit ? 'Listing updated.' : 'Listing posted.');
        }
        return redirect()->route('dashboard.listings');
    }

    /**
     * Catch likely cross-account broker re-listings.
     * Returns a list of human-readable reasons; empty array = listing is clean.
     */
    protected function detectDuplicates(): array
    {
        $reasons = [];
        $ownerId = auth()->id();

        if ($this->property->geohash) {
            $addrMatch = Property::query()
                ->where('geohash', $this->property->geohash)
                ->where('bedrooms', $this->property->bedrooms)
                ->where('owner_id', '!=', $ownerId)
                ->where('id', '!=', $this->property->id)
                ->whereIn('status', ['published', 'under_review', 'expired'])
                ->exists();
            if ($addrMatch) {
                $reasons[] = 'another listing exists at this address with the same bedroom count';
            }
        }

        $newPhashes = $this->property->photos()->whereNotNull('phash')->pluck('phash')->all();
        if ($newPhashes) {
            $photoMatch = PropertyPhoto::query()
                ->whereIn('phash', $newPhashes)
                ->whereHas('property', fn ($q) => $q->where('owner_id', '!=', $ownerId))
                ->exists();
            if ($photoMatch) {
                $reasons[] = 'one or more photos match an existing listing by a different owner';
            }
        }

        return $reasons;
    }

    public function deletePhoto(int $photoId): void
    {
        if (!$this->property) {
            return;
        }
        $photo = $this->property->photos()->whereKey($photoId)->first();
        if ($photo) {
            if (!str_starts_with($photo->path, 'http')) {
                Storage::disk('public')->delete($photo->path);
            }
            $photo->delete();
            $this->existingPhotos = array_values(array_filter(
                $this->existingPhotos,
                fn ($p) => $p['id'] !== $photoId,
            ));
        }
    }

    public function setCover(int $photoId): void
    {
        if (!$this->property) {
            return;
        }
        $this->property->photos()->update(['is_cover' => false]);
        $this->property->photos()->whereKey($photoId)->update(['is_cover' => true]);
        $this->existingPhotos = array_map(fn ($p) => array_merge($p, ['is_cover' => $p['id'] === $photoId]), $this->existingPhotos);
    }

    public function updatedLatitude(): void
    {
        // forces re-render so server-side validation can use new coords
    }

    public function render()
    {
        return view('livewire.owner.property-form', [
            'allTypes' => Property::TYPES,
            'allFurnishing' => Property::FURNISHING,
            'allAvailableFor' => Property::AVAILABLE_FOR,
            'amenities' => Amenity::orderBy('sort_order')->get(),
        ]);
    }
}
