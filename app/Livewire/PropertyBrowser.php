<?php

namespace App\Livewire;

use App\Models\Amenity;
use App\Models\Property;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class PropertyBrowser extends Component
{
    use WithPagination;

    #[Url(as: 'view', except: 'grid')]
    public string $view = 'grid';

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'type')]
    public array $types = [];

    #[Url(as: 'amenity')]
    public array $amenities = [];

    #[Url(except: '')]
    public ?string $price = null;

    #[Url(except: null)]
    public ?int $min_price = null;

    #[Url(except: null)]
    public ?int $max_price = null;

    #[Url(except: null)]
    public ?int $bedrooms = null;

    #[Url(as: 'sort', except: 'newest')]
    public string $sort = 'newest';

    public ?float $boundsSouth = null;
    public ?float $boundsWest = null;
    public ?float $boundsNorth = null;
    public ?float $boundsEast = null;

    public function updatingTypes(): void { $this->resetPage(); }
    public function updatingAmenities(): void { $this->resetPage(); }
    public function updatingMinPrice(): void { $this->resetPage(); }
    public function updatingMaxPrice(): void { $this->resetPage(); }
    public function updatingBedrooms(): void { $this->resetPage(); }
    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingSort(): void { $this->resetPage(); }

    public function updatingPrice(): void
    {
        $this->resetPage();
    }

    public function updatedPrice(): void
    {
        match ($this->price) {
            '0-15000' => [$this->min_price, $this->max_price] = [null, 15000],
            '15000-25000' => [$this->min_price, $this->max_price] = [15000, 25000],
            '25000-50000' => [$this->min_price, $this->max_price] = [25000, 50000],
            '50000-9999999' => [$this->min_price, $this->max_price] = [50000, null],
            default => null,
        };
    }

    public function setView(string $view): void
    {
        $this->view = in_array($view, ['list', 'grid', 'map'], true) ? $view : 'grid';
    }

    public function clearAll(): void
    {
        $this->reset(['types', 'amenities', 'min_price', 'max_price', 'price', 'bedrooms', 'search']);
        $this->resetPage();
    }

    public function mapMoved(float $south, float $west, float $north, float $east): void
    {
        $this->boundsSouth = $south;
        $this->boundsWest = $west;
        $this->boundsNorth = $north;
        $this->boundsEast = $east;
        $this->resetPage();
    }

    protected function baseQuery()
    {
        $q = Property::query()
            ->active()
            ->forRent()
            ->with(['photos', 'amenities'])
            ->search($this->search)
            ->rentBetween($this->min_price, $this->max_price);

        if (!empty($this->types)) {
            $q->propertyTypes($this->types);
        }
        if (!empty($this->amenities)) {
            $q->hasAmenities($this->amenities);
        }
        if ($this->bedrooms) {
            $q->bedroomsAtLeast($this->bedrooms);
        }
        if ($this->view === 'map' && $this->boundsSouth !== null) {
            $q->withinBounds($this->boundsSouth, $this->boundsWest, $this->boundsNorth, $this->boundsEast);
        }

        return match ($this->sort) {
            'price_low' => $q->orderBy('rent_npr'),
            'price_high' => $q->orderByDesc('rent_npr'),
            'beds_high' => $q->orderByDesc('bedrooms'),
            default => $q->latest('published_at'),
        };
    }

    public function render(): View
    {
        $perPage = $this->view === 'map' ? 60 : 12;
        $properties = $this->baseQuery()->paginate($perPage);

        return view('livewire.property-browser', [
            'properties' => $properties,
            'allAmenities' => Amenity::orderBy('sort_order')->get(),
            'allTypes' => Property::TYPES,
            'priceBuckets' => $this->priceHistogram(),
            'mapProperties' => $this->view === 'map' ? $this->buildMapPayload($properties) : null,
        ]);
    }

    protected function priceHistogram(): array
    {
        $boundaries = [0, 10000, 15000, 20000, 25000, 30000, 40000, 50000, 70000, 100000, 200000];
        $counts = [];
        $base = Property::query()->active()->forRent();
        foreach ($boundaries as $i => $low) {
            $high = $boundaries[$i + 1] ?? null;
            $count = (clone $base)
                ->where('rent_npr', '>=', $low)
                ->when($high, fn ($qq) => $qq->where('rent_npr', '<', $high))
                ->count();
            $counts[] = ['low' => $low, 'high' => $high, 'count' => $count];
        }
        return $counts;
    }

    protected function buildMapPayload(LengthAwarePaginator $properties): array
    {
        return $properties->getCollection()->map(fn (Property $p) => [
            'id' => $p->id,
            'slug' => $p->slug,
            'title' => $p->title,
            'locality' => $p->locality,
            'city' => $p->city,
            'rent' => $p->rent_npr,
            'lat' => (float) $p->latitude,
            'lng' => (float) $p->longitude,
            'cover' => $p->coverPhotoUrl(),
        ])->all();
    }
}
