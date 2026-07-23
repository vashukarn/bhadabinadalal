@extends('layouts.app')

@section('title', 'Rent direct from owners in Kathmandu — no brokers')
@section('description', 'Browse verified rental properties in Kathmandu, Lalitpur and Bhaktapur. Talk directly to owners. No broker fees, no commissions, no fake leads. Powered by OpenStreetMap.')
@section('canonical', url('/'))

@push('head')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'WebSite',
    'name' => config('app.name'),
    'url' => url('/'),
    'potentialAction' => [
        '@type' => 'SearchAction',
        'target' => [
            '@type' => 'EntryPoint',
            'urlTemplate' => url('/rentals').'?q={search_term_string}',
        ],
        'query-input' => 'required name=search_term_string',
    ],
], JSON_UNESCAPED_SLASHES) !!}
</script>
@endpush

@section('content')

<section class="relative isolate overflow-hidden bg-ink-950 text-white">
    <div class="absolute inset-0 -z-10">
        <img src="https://images.unsplash.com/photo-1605276374104-dee2a0ed3cd6?auto=format&fit=crop&w=2400&q=70"
             alt="Kathmandu rooftops" class="h-full w-full object-cover opacity-50">
        <div class="absolute inset-0 bg-gradient-to-b from-ink-950/80 via-ink-950/60 to-ink-50"></div>
    </div>

    <div class="mx-auto max-w-screen-2xl px-6 pb-32 pt-20 sm:pt-28">
        <div class="max-w-2xl">
            <p class="mb-4 inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-medium uppercase tracking-wider ring-1 ring-white/20">
                <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
                No brokers · No commissions · Talk to owners directly
            </p>
            <h1 class="text-4xl font-bold leading-[1.05] tracking-tight sm:text-6xl">
                Find your next home in Kathmandu — <span class="text-brand-400">without a broker.</span>
            </h1>
            <p class="mt-5 max-w-xl text-lg text-white/80">
                Browse verified rental properties posted by owners across Kathmandu, Lalitpur and Bhaktapur.
                Save the listings you love, reveal owner contacts instantly, and move in faster.
            </p>
        </div>

        <form action="{{ route('properties.index') }}" method="GET"
              class="mt-10 flex flex-wrap items-center gap-2 rounded-full bg-white p-2 text-ink-900 shadow-2xl ring-1 ring-white/10 sm:max-w-3xl">
            <div class="flex flex-1 items-center gap-2 rounded-full px-4 py-2.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-ink-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                <input name="q" type="text" placeholder="Try Baneshwor, Sanepa, Jhamsikhel…"
                       class="flex-1 bg-transparent text-base placeholder-ink-400 focus:outline-none">
            </div>
            <div class="hidden h-8 w-px bg-ink-200 sm:block"></div>
            <select name="bedrooms" class="hidden rounded-full px-4 py-2.5 text-sm focus:outline-none sm:block">
                <option value="">Any bedrooms</option>
                @foreach ([1, 2, 3, 4] as $b)
                    <option value="{{ $b }}">{{ $b }}+ Bed</option>
                @endforeach
            </select>
            <button type="submit" class="grid h-12 w-12 place-items-center rounded-full bg-brand-500 text-white shadow-lg hover:bg-brand-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
            </button>
        </form>

        <div class="mt-10 flex flex-wrap gap-2 text-sm text-white/80">
            <span class="opacity-70">Popular:</span>
            @foreach (['Baneshwor', 'Thamel', 'Sanepa', 'Jhamsikhel', 'Boudha', 'Maharajgunj', 'Pulchowk'] as $tag)
                <a href="{{ route('properties.index', ['q' => $tag]) }}" class="rounded-full bg-white/10 px-3 py-1 ring-1 ring-white/15 hover:bg-white/20">{{ $tag }}</a>
            @endforeach
        </div>
    </div>
</section>

<section class="mx-auto -mt-16 max-w-screen-2xl px-6">
    <div class="grid gap-4 md:grid-cols-3">
        @foreach ([
            ['title' => 'Owners post directly', 'body' => 'Every listing is uploaded by the property owner themselves. No agents in the middle.', 'icon' => '🏠'],
            ['title' => 'Open-source maps', 'body' => 'Powered by OpenStreetMap, so neighbourhood data stays free and accurate.', 'icon' => '🗺️'],
            ['title' => 'Verified contacts', 'body' => 'See an owner\'s phone number only after we verify yours by SMS — no fake leads.', 'icon' => '✅'],
        ] as $card)
            <div class="card p-6">
                <div class="text-2xl">{{ $card['icon'] }}</div>
                <h3 class="mt-3 text-base font-semibold text-ink-900">{{ $card['title'] }}</h3>
                <p class="mt-1 text-sm text-ink-500">{{ $card['body'] }}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="mx-auto max-w-screen-2xl px-6 py-16">
    <div class="mb-8 flex items-end justify-between">
        <div>
            <h2 class="text-2xl font-bold text-ink-900">Newest in Kathmandu</h2>
            <p class="mt-1 text-sm text-ink-500">Fresh listings posted in the last few days.</p>
        </div>
        <a href="{{ route('properties.index') }}" class="text-sm font-medium text-brand-700 hover:underline">View all →</a>
    </div>

    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @foreach ($featured as $property)
            <x-property-card :property="$property" />
        @endforeach
    </div>
</section>

@endsection
