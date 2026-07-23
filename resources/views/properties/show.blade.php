@extends('layouts.app')

@section('title', $property->title.' — Rs. '.number_format($property->rent_npr).'/month in '.$property->shortAddress())
@section('description', 'Rent this '.$property->bedrooms.'BHK '.$property->typeLabel().' in '.$property->shortAddress().' for Rs. '.number_format($property->rent_npr).'/month. '.\Illuminate\Support\Str::limit(strip_tags($property->description), 120))
@section('og_type', 'website')
@section('og_image', route('og.property', ['slug' => $property->slug]))
@section('canonical', route('properties.show', $property))

@push('head')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Accommodation',
    'name' => $property->title,
    'description' => strip_tags($property->description),
    'url' => route('properties.show', $property),
    'numberOfRooms' => $property->bedrooms,
    'numberOfBathroomsTotal' => $property->bathrooms,
    'floorSize' => $property->area_sqft ? [
        '@type' => 'QuantitativeValue',
        'value' => $property->area_sqft,
        'unitCode' => 'FTK',
    ] : null,
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => $property->address_line,
        'addressLocality' => $property->locality,
        'addressRegion' => $property->city,
        'addressCountry' => 'NP',
    ],
    'geo' => [
        '@type' => 'GeoCoordinates',
        'latitude' => $property->latitude,
        'longitude' => $property->longitude,
    ],
    'image' => $property->photos->map(fn ($p) => $p->url())->take(8)->values(),
    'amenityFeature' => $property->amenities->map(fn ($a) => [
        '@type' => 'LocationFeatureSpecification',
        'name' => $a->label,
        'value' => true,
    ])->values(),
    'offers' => [
        '@type' => 'Offer',
        'availability' => 'https://schema.org/InStock',
        'price' => $property->rent_npr,
        'priceCurrency' => 'NPR',
        'priceSpecification' => [
            '@type' => 'UnitPriceSpecification',
            'price' => $property->rent_npr,
            'priceCurrency' => 'NPR',
            'unitText' => 'MONTH',
        ],
        'seller' => [
            '@type' => 'Person',
            'name' => $property->owner->name,
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Rentals', 'item' => url('/rentals')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $property->locality, 'item' => url('/rentals-in/'.strtolower($property->locality))],
        ['@type' => 'ListItem', 'position' => 4, 'name' => $property->title],
    ],
], JSON_UNESCAPED_SLASHES) !!}
</script>
@endpush

@section('content')

<div class="mx-auto max-w-screen-2xl px-6 py-6">

    {{-- Back nav + title --}}
    <div class="mb-4 flex items-center gap-3 text-sm">
        <a href="{{ route('properties.index') }}" class="grid h-9 w-9 place-items-center rounded-full bg-white ring-1 ring-ink-200 hover:bg-ink-100">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/></svg>
        </a>
        <a href="{{ route('properties.index') }}" class="text-ink-500 hover:text-ink-900">Back to results</a>
    </div>

    {{-- Photo gallery --}}
    @php $photos = $property->photos; @endphp
    <div class="grid gap-2 lg:grid-cols-3" x-data="{ idx: 0 }">
        <div class="lg:col-span-2">
            <div class="relative aspect-[4/3] overflow-hidden rounded-2xl bg-ink-100">
                @foreach ($photos as $i => $photo)
                    <img src="{{ $photo->url() }}" alt="{{ $photo->alt }}"
                         class="absolute inset-0 h-full w-full object-cover transition-opacity duration-300"
                         x-show="idx === {{ $i }}" x-transition.opacity {{ $i === 0 ? '' : 'x-cloak' }}>
                @endforeach
                @if ($photos->count() > 1)
                    <button @click="idx = (idx + {{ $photos->count() }} - 1) % {{ $photos->count() }}" class="absolute left-3 top-1/2 grid h-10 w-10 -translate-y-1/2 place-items-center rounded-full bg-white/90 text-ink-900 shadow hover:bg-white">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/></svg>
                    </button>
                    <button @click="idx = (idx + 1) % {{ $photos->count() }}" class="absolute right-3 top-1/2 grid h-10 w-10 -translate-y-1/2 place-items-center rounded-full bg-white/90 text-ink-900 shadow hover:bg-white">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                    </button>
                @endif
            </div>
        </div>
        <div class="grid grid-cols-2 gap-2 lg:grid-cols-1 lg:grid-rows-3">
            @foreach ($photos->skip(1)->take(3) as $i => $photo)
                <button @click="idx = {{ $i + 1 }}" class="aspect-[4/3] overflow-hidden rounded-2xl bg-ink-100 lg:aspect-auto">
                    <img src="{{ $photo->url() }}" alt="" class="h-full w-full object-cover">
                </button>
            @endforeach
        </div>
    </div>

    <div class="mt-8 grid gap-10 lg:grid-cols-3">
        {{-- Content --}}
        <div class="lg:col-span-2">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight text-ink-900">{{ $property->title }}</h1>
                    <p class="mt-1 text-ink-500">{{ $property->address_line }}, {{ $property->locality }}, {{ $property->city }}</p>
                </div>
                @auth
                    <form method="POST" action="{{ route('favorites.toggle', $property) }}">
                        @csrf
                        @php $isFav = $property->isFavoritedBy(auth()->user()); @endphp
                        <button class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-medium ring-1 ring-ink-200 hover:bg-ink-100">
                            @if ($isFav)
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#ef4444" class="h-4 w-4"><path d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/></svg>
                                Saved
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/></svg>
                                Save
                            @endif
                        </button>
                    </form>
                @endauth
            </div>

            <div class="mt-6 flex flex-wrap gap-3">
                <span class="pill"><strong class="mr-1">{{ $property->typeLabel() }}</strong></span>
                <span class="pill">{{ $property->bedrooms }} Beds</span>
                <span class="pill">{{ $property->bathrooms }} Baths</span>
                @if ($property->area_sqft)
                    <span class="pill">{{ number_format($property->area_sqft) }} sqft</span>
                @endif
                <span class="pill">{{ \App\Models\Property::FURNISHING[$property->furnishing] ?? $property->furnishing }}</span>
                <span class="pill">For {{ \App\Models\Property::AVAILABLE_FOR[$property->available_for] ?? $property->available_for }}</span>
                @if ($property->available_from)
                    <span class="pill">From {{ $property->available_from->format('d M Y') }}</span>
                @endif
            </div>

            <section class="mt-10">
                <h2 class="text-xl font-semibold text-ink-900">About this place</h2>
                <div class="mt-3 whitespace-pre-line text-[15px] leading-7 text-ink-700">{{ $property->description }}</div>
            </section>

            @if ($property->amenities->isNotEmpty())
                <section class="mt-10">
                    <h2 class="text-xl font-semibold text-ink-900">Amenities</h2>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        @foreach ($property->amenities as $amenity)
                            <div class="flex items-center gap-3 rounded-xl bg-white p-3 ring-1 ring-ink-100">
                                <span class="grid h-9 w-9 place-items-center rounded-lg bg-brand-50 text-brand-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75 10.5 18.75 19.5 5.25"/></svg>
                                </span>
                                <span class="text-sm font-medium text-ink-800">{{ $amenity->label }}</span>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <section class="mt-10">
                <h2 class="text-xl font-semibold text-ink-900">Location</h2>
                <p class="mt-1 text-sm text-ink-500">{{ $property->locality }}, {{ $property->city }}</p>
                <div wire:ignore id="single-map" class="mt-4 h-80 overflow-hidden rounded-2xl ring-1 ring-ink-100"></div>
            </section>
        </div>

        {{-- Sidebar: price + contact reveal --}}
        <aside class="lg:col-span-1">
            <div class="card sticky top-4 space-y-4 p-6">
                <div>
                    <div class="text-3xl font-bold text-ink-900">Rs. {{ number_format($property->rent_npr) }}<span class="text-base font-normal text-ink-500">/mo</span></div>
                    @if ($property->deposit_npr)
                        <div class="mt-1 text-sm text-ink-500">+ Rs. {{ number_format($property->deposit_npr) }} security deposit</div>
                    @endif
                </div>

                @if ($property->isUnclaimed())
                    <livewire:claim-listing :property="$property" :key="'claim-'.$property->id" />
                @endif

                <div class="rounded-xl bg-ink-50 p-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ $property->owner->avatarUrl() }}" alt="" class="h-12 w-12 rounded-full ring-2 ring-white">
                        <div>
                            <div class="text-sm font-semibold text-ink-900">
                                @if ($property->isUnclaimed())
                                    Owner (unclaimed)
                                @else
                                    {{ $property->owner->name }}
                                @endif
                            </div>
                            <div class="text-xs text-ink-500">
                                @if ($property->isUnclaimed())
                                    Listing aggregated from a public source
                                @else
                                    Owner · joined {{ $property->owner->created_at->format('M Y') }}
                                @endif
                            </div>
                        </div>
                    </div>

                    @if ($property->canSeeOwnerContact(auth()->user()) && !$property->isUnclaimed())
                        <div class="mt-4 rounded-lg bg-white p-3 text-center ring-1 ring-ink-200">
                            <div class="text-xs uppercase tracking-wider text-ink-500">Owner phone</div>
                            <a href="tel:{{ $property->owner->phone }}" class="mt-1 block text-lg font-semibold text-brand-700">{{ $property->owner->phone }}</a>
                        </div>
                    @endif
                </div>

                <div class="rounded-xl bg-white p-4 ring-1 ring-ink-100">
                    <h3 class="mb-3 text-sm font-semibold text-ink-900">Make a counter-offer</h3>
                    <livewire:bid-form :property="$property" :key="'bid-'.$property->id" />
                </div>

                @auth
                    @if (!auth()->user()->isPhoneVerified())
                        <div class="rounded-xl bg-amber-50 p-3 text-xs text-amber-900 ring-1 ring-amber-200">
                            <a href="{{ route('phone.verify') }}" class="font-semibold underline">Verify your phone</a> to enable bidding.
                        </div>
                    @endif
                @endauth

                <div class="rounded-xl bg-white p-4 text-xs text-ink-500 ring-1 ring-ink-100">
                    <p class="font-semibold text-ink-700">Safety tip</p>
                    <p class="mt-1">Always visit a property in person before paying any deposit. {{ config('app.name') }} never asks for advance payments.</p>
                </div>

                <div class="flex justify-end">
                    <livewire:report-listing :property="$property" :key="'rep-'.$property->id" />
                </div>
            </div>
        </aside>
    </div>
</div>

@push('scripts')
<script>
    window.addEventListener('load', () => {
        if (window.UnistateMap) {
            window.UnistateMap.single('single-map', {{ $property->latitude }}, {{ $property->longitude }}, 'Rs. {{ number_format($property->rent_npr) }}/mo');
        }
    });
</script>
@endpush

@endsection
