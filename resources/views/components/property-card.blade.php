@props(['property', 'showFavorite' => true])

@php
    $cover = $property->coverPhotoUrl();
    $isNew = $property->published_at && $property->published_at->gt(now()->subDays(7));
    $isFavorited = auth()->check() ? $property->isFavoritedBy(auth()->user()) : false;
@endphp

<article class="card group relative flex flex-col">
    <a href="{{ route('properties.show', $property) }}" class="block">
        <div class="relative aspect-[4/3] overflow-hidden bg-ink-100">
            @if ($cover)
                <img src="{{ $cover }}" alt="{{ $property->title }}" loading="lazy"
                     class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
            @endif
            @if ($property->isUnclaimed())
                <span class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-amber-100/95 px-3 py-1 text-xs font-semibold text-amber-900 shadow ring-1 ring-amber-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75"/></svg>
                    Unclaimed
                </span>
            @elseif ($property->is_featured)
                <span class="absolute left-3 top-3 rounded-full bg-white/95 px-3 py-1 text-xs font-semibold text-ink-900 shadow">
                    Verified Owner
                </span>
            @elseif ($isNew)
                <span class="absolute left-3 top-3 rounded-full bg-white/95 px-3 py-1 text-xs font-semibold text-ink-900 shadow">
                    New Listing
                </span>
            @endif
        </div>
    </a>

    @if ($showFavorite)
        <form method="POST" action="{{ route('favorites.toggle', $property) }}" class="absolute right-3 top-3">
            @csrf
            <button type="submit"
                    class="grid h-9 w-9 place-items-center rounded-full bg-white/95 text-ink-900 shadow transition hover:scale-105"
                    aria-label="Save to favorites">
                @if ($isFavorited)
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#ef4444" stroke="#ef4444" stroke-width="1.5" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/></svg>
                @else
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/></svg>
                @endif
            </button>
        </form>
    @endif

    <div class="flex flex-1 flex-col gap-3 p-4">
        <a href="{{ route('properties.show', $property) }}" class="block">
            <h3 class="text-base font-semibold leading-tight text-ink-900 line-clamp-1 group-hover:text-brand-700">
                {{ $property->title }}
            </h3>
            <p class="mt-1 text-sm text-ink-500 line-clamp-1">{{ $property->address_line }}, {{ $property->locality }}</p>
        </a>

        <div class="flex flex-wrap items-center gap-1.5">
            <span class="pill">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-3.5 w-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372c1.503 0 2.95-.225 4.312-.642m-.001-.001c-.224-.836-.585-1.6-1.061-2.262-.475-.66-1.06-1.207-1.726-1.598a4.5 4.5 0 0 0-2.234-.625c-.78 0-1.527.198-2.182.555M9 12a3 3 0 1 0-6 0 3 3 0 0 0 6 0Zm15 0a3 3 0 1 0-6 0 3 3 0 0 0 6 0Zm-6 0c0 1.657-1.343 3-3 3s-3-1.343-3-3 1.343-3 3-3 3 1.343 3 3Z"/></svg>
                {{ $property->bedrooms }}–{{ $property->bedrooms + 2 }}
            </span>
            <span class="pill">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-3.5 w-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12V8a3 3 0 0 1 3-3h12a3 3 0 0 1 3 3v4M3 12h18M3 12v4a3 3 0 0 0 3 3h12a3 3 0 0 0 3-3v-4M7 19v2m10-2v2"/></svg>
                {{ $property->bedrooms }} Bed{{ $property->bedrooms > 1 ? 's' : '' }}
            </span>
            <span class="pill">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-3.5 w-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12h16M4 12V8a4 4 0 0 1 4-4h2v3m10 5v4a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4v-4m4 8v2m8-2v2"/></svg>
                {{ $property->bathrooms }} Bath
            </span>
        </div>

        <div class="mt-auto flex items-end justify-between border-t border-ink-100 pt-3">
            <div>
                <span class="text-lg font-bold tracking-tight text-ink-900">Rs. {{ number_format($property->rent_npr) }}</span>
                <span class="ml-1 text-xs text-ink-500">/ month</span>
            </div>
            @if ($property->view_count > 0)
                <div class="flex items-center gap-1 rounded-full bg-ink-50 px-2 py-1 text-xs text-ink-600">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#facc15" class="h-3.5 w-3.5"><path d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z"/></svg>
                    <span class="font-semibold">{{ number_format($property->view_count) }}</span>
                </div>
            @endif
        </div>
    </div>
</article>
