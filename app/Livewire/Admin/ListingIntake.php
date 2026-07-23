<?php

namespace App\Livewire\Admin;

use App\Models\Amenity;
use App\Models\Property;
use App\Models\PropertyPhoto;
use App\Models\User;
use App\Services\ListingParser;
use App\Services\PhotoHasher;
use App\Support\Geohash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use RuntimeException;

class ListingIntake extends Component
{
    use WithFileUploads;

    public string $rawText = '';
    public bool $parsing = false;
    public ?string $parseError = null;
    public bool $hasParsed = false;
    public string $confidence = '';

    public string $title = '';
    public string $description = '';
    public string $property_type = 'flat';
    public int $rent_npr = 0;
    public ?int $deposit_npr = null;
    public int $bedrooms = 1;
    public int $bathrooms = 1;
    public int $parking_count = 0;
    public ?int $area_sqft = null;
    public string $furnishing = 'unfurnished';
    public string $available_for = 'anyone';
    public string $address_line = '';
    public string $locality = '';
    public string $city = 'Kathmandu';
    public ?string $original_phone = null;
    public array $selectedAmenitySlugs = [];

    public float $latitude = 27.7172;
    public float $longitude = 85.3240;

    #[Validate(['array', 'max:10'])]
    public array $photos = [];

    public ?int $createdPropertyId = null;

    public function parseText(ListingParser $parser): void
    {
        $this->resetErrorBag();
        $this->parseError = null;

        if (mb_strlen(trim($this->rawText)) < 30) {
            $this->parseError = 'Paste a longer snippet (at least 30 characters).';
            return;
        }

        $this->parsing = true;

        try {
            $data = $parser->parse($this->rawText);
        } catch (RuntimeException $e) {
            $this->parseError = $e->getMessage();
            $this->parsing = false;
            return;
        }

        foreach ($data as $k => $v) {
            if ($k === 'amenities') {
                $this->selectedAmenitySlugs = (array) $v;
                continue;
            }
            if ($k === 'phone') {
                $this->original_phone = $v;
                continue;
            }
            if ($k === 'confidence') {
                $this->confidence = (string) $v;
                continue;
            }
            if (property_exists($this, $k)) {
                $this->{$k} = $v;
            }
        }

        $this->hasParsed = true;
        $this->parsing = false;
    }

    public function publish(): void
    {
        $this->resetErrorBag();

        $this->validate([
            'title' => 'required|string|min:8|max:140',
            'description' => 'required|string|min:30|max:4000',
            'rent_npr' => 'required|integer|min:1000|max:10000000',
            'bedrooms' => 'required|integer|min:0|max:20',
            'bathrooms' => 'required|integer|min:0|max:20',
            'address_line' => 'required|string|max:255',
            'locality' => 'required|string|max:120',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'original_phone' => 'required|string|min:10|max:20',
            'photos.*' => 'image|max:5120',
        ]);

        $system = $this->systemUser();

        $property = Property::create([
            'owner_id' => $system->id,
            'title' => $this->title,
            'description' => $this->description,
            'property_type' => $this->property_type,
            'listing_type' => 'rent',
            'rent_npr' => $this->rent_npr,
            'deposit_npr' => $this->deposit_npr,
            'bedrooms' => $this->bedrooms,
            'bathrooms' => $this->bathrooms,
            'parking_count' => $this->parking_count,
            'area_sqft' => $this->area_sqft,
            'furnishing' => $this->furnishing,
            'available_for' => $this->available_for,
            'address_line' => $this->address_line,
            'locality' => $this->locality,
            'city' => $this->city,
            'district' => $this->city,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'status' => 'published',
            'published_at' => now(),
            'posted_on_behalf' => true,
            'original_phone' => $this->original_phone,
        ]);

        if ($this->selectedAmenitySlugs) {
            $amenityIds = Amenity::whereIn('slug', $this->selectedAmenitySlugs)->pluck('id')->all();
            $property->amenities()->sync($amenityIds);
        }

        $hasher = app(PhotoHasher::class);
        foreach ($this->photos as $i => $photo) {
            $path = $photo->store('property-photos', 'public');
            $localPath = Storage::disk('public')->path($path);
            $phash = file_exists($localPath) ? $hasher->hash($localPath) : null;
            PropertyPhoto::create([
                'property_id' => $property->id,
                'path' => $path,
                'phash' => $phash,
                'sort_order' => $i,
                'is_cover' => $i === 0,
            ]);
        }

        $this->createdPropertyId = $property->id;
        session()->flash('flash', 'Listing published as posted-on-behalf. Owner can claim via the URL.');
    }

    protected function systemUser(): User
    {
        $email = config('admin.system_email');
        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => 'Aggregated by '.config('app.name'),
                'phone' => '+977000000000'.random_int(0, 9),
                'password' => bcrypt(Str::random(40)),
                'phone_verified_at' => now(),
                'is_active' => false,
            ],
        );
        return $user;
    }

    public function resetAll(): void
    {
        $this->reset();
        $this->latitude = 27.7172;
        $this->longitude = 85.3240;
    }

    public function render()
    {
        return view('livewire.admin.listing-intake', [
            'allAmenities' => Amenity::orderBy('sort_order')->get(),
            'allTypes' => Property::TYPES,
            'allFurnishing' => Property::FURNISHING,
            'allAvailableFor' => Property::AVAILABLE_FOR,
        ]);
    }
}
