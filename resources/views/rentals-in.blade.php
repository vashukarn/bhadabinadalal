@extends('layouts.app')

@php
    $h1 = ($locality['city_only'] ?? false)
        ? "Rent house, flat &amp; room in {$locality['name']}"
        : "Rent in {$locality['name']}, {$locality['city']}";
    $metaTitle = ($locality['city_only'] ?? false)
        ? "Houses, flats &amp; rooms for rent in {$locality['name']} — direct from owners"
        : "Rentals in {$locality['name']}, {$locality['city']} — no broker, direct from owners";
    $metaDesc = $totalCount > 0
        ? "{$totalCount} verified rental properties in {$locality['name']}"
            . ($totalCount > 0 && $minRent ? ", Rs.".number_format($minRent)."–Rs.".number_format($maxRent)."/month" : "")
            . ". Talk directly to property owners on " . config('app.name') . " — no brokers, no commissions."
        : "Looking for rentals in {$locality['name']}? Post your search on " . config('app.name') . ", or browse other localities in Kathmandu valley.";
@endphp

@section('title', $metaTitle)
@section('description', $metaDesc)
@section('canonical', url('/rentals-in/'.$slug))
@section('og_image', route('og.locality', ['slug' => $slug]))

@section('content')
<div class="bg-ink-50">
    <section class="border-b border-ink-100 bg-white">
        <div class="mx-auto max-w-screen-2xl px-6 py-10">
            <nav aria-label="Breadcrumb" class="mb-3 text-xs text-ink-500">
                <ol class="flex items-center gap-1.5">
                    <li><a href="/" class="hover:text-ink-900">Home</a></li>
                    <li>·</li>
                    <li><a href="/rentals" class="hover:text-ink-900">Rentals</a></li>
                    <li>·</li>
                    <li class="text-ink-900">{{ $locality['name'] }}</li>
                </ol>
            </nav>
            <h1 class="text-3xl font-bold tracking-tight text-ink-900 sm:text-4xl">{!! $h1 !!}</h1>
            <p class="mt-2 max-w-2xl text-ink-600">
                Browse {{ $totalCount }} {{ $totalCount === 1 ? 'rental' : 'rentals' }} in
                <strong class="text-ink-900">{{ $locality['name'] }}</strong>
                @if (!($locality['city_only'] ?? false)), {{ $locality['city'] }}@endif —
                posted directly by property owners on {{ config('app.name') }}.
                @if ($minRent && $maxRent && $minRent !== $maxRent)
                    Rent ranges from <strong>Rs. {{ number_format($minRent) }}</strong> to <strong>Rs. {{ number_format($maxRent) }}</strong> per month.
                @endif
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-screen-2xl px-6 py-10">
        @if ($properties->isEmpty())
            <div class="mb-8">
                <livewire:rental-alert-form :localitySlug="$slug" :localityLabel="$locality['name']" />
            </div>
            <div class="card grid place-items-center py-12 text-center">
                <p class="text-base font-medium text-ink-700">Browse nearby localities while you wait</p>
                <a href="{{ route('properties.index') }}" class="btn-primary mt-4">See all rentals</a>
            </div>
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($properties as $property)
                    <x-property-card :property="$property" />
                @endforeach
            </div>
            <div class="mt-8">{{ $properties->links() }}</div>
        @endif
    </section>

    <section class="border-t border-ink-100 bg-white">
        <div class="mx-auto max-w-screen-2xl px-6 py-12">
            <h2 class="text-xl font-bold text-ink-900">Other popular localities</h2>
            <div class="mt-4 flex flex-wrap gap-2">
                @foreach (\App\Support\Localities::all() as $otherSlug => $other)
                    @if ($otherSlug !== $slug)
                        <a href="{{ url('/rentals-in/'.$otherSlug) }}"
                           class="rounded-full bg-ink-100 px-4 py-1.5 text-sm font-medium text-ink-700 hover:bg-ink-200">
                            Rent in {{ $other['name'] }}
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
</div>

@push('head')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'CollectionPage',
    'name' => $h1,
    'description' => $metaDesc,
    'url' => url('/rentals-in/'.$slug),
    'breadcrumb' => [
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Rentals', 'item' => url('/rentals')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $locality['name']],
        ],
    ],
    'mainEntity' => [
        '@type' => 'ItemList',
        'numberOfItems' => $totalCount,
        'itemListElement' => $properties->map(fn ($p, $i) => [
            '@type' => 'ListItem',
            'position' => $i + 1,
            'url' => route('properties.show', $p),
            'name' => $p->title,
        ])->values(),
    ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@endsection
