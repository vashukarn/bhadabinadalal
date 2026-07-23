@if ($properties->isEmpty())
    <div class="space-y-6">
        <div class="card grid place-items-center px-8 py-12 text-center">
            <p class="text-lg font-semibold text-ink-900">No rentals match those filters.</p>
            <p class="mt-1 text-sm text-ink-500">Try clearing some filters or expanding your price range.</p>
        </div>
        <livewire:rental-alert-form />
    </div>
@else
    <div class="space-y-4">
        @foreach ($properties as $property)
            @php $cover = $property->coverPhotoUrl(); @endphp
            <a href="{{ route('properties.show', $property) }}"
               class="card group flex flex-col overflow-hidden md:flex-row">
                <div class="relative aspect-[4/3] w-full overflow-hidden bg-ink-100 md:w-72 md:shrink-0">
                    @if ($cover)
                        <img src="{{ $cover }}" alt="{{ $property->title }}" loading="lazy"
                             class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                    @endif
                </div>
                <div class="flex flex-1 flex-col gap-2 p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-semibold leading-tight text-ink-900 group-hover:text-brand-700">{{ $property->title }}</h3>
                            <p class="mt-1 text-sm text-ink-500">{{ $property->address_line }}, {{ $property->locality }}, {{ $property->city }}</p>
                        </div>
                        <div class="shrink-0 text-right">
                            <div class="text-xl font-bold text-ink-900">Rs. {{ number_format($property->rent_npr) }}</div>
                            <div class="text-xs text-ink-500">per month</div>
                        </div>
                    </div>

                    <p class="line-clamp-2 text-sm text-ink-600">{{ \Illuminate\Support\Str::limit($property->description, 220) }}</p>

                    <div class="mt-auto flex flex-wrap items-center gap-1.5">
                        <span class="pill">{{ $property->typeLabel() }}</span>
                        <span class="pill">{{ $property->bedrooms }} Bed{{ $property->bedrooms > 1 ? 's' : '' }}</span>
                        <span class="pill">{{ $property->bathrooms }} Bath</span>
                        @if ($property->area_sqft)
                            <span class="pill">{{ number_format($property->area_sqft) }} sqft</span>
                        @endif
                        @if ($property->parking_count > 0)
                            <span class="pill">{{ $property->parking_count }} Parking</span>
                        @endif
                        @foreach ($property->amenities->take(3) as $amenity)
                            <span class="pill">{{ $amenity->label }}</span>
                        @endforeach
                        @if ($property->amenities->count() > 3)
                            <span class="pill">+{{ $property->amenities->count() - 3 }} more</span>
                        @endif
                    </div>
                </div>
            </a>
        @endforeach
    </div>
@endif
