<div wire:key="property-browser-{{ $view }}">

    {{-- View toggle + search bar (dark sub-header strip) --}}
    <div class="bg-ink-950 text-white">
        <div class="mx-auto flex max-w-screen-2xl flex-wrap items-center gap-3 px-6 py-3">
            <div class="flex items-center gap-1 rounded-full bg-white/5 p-1 text-sm ring-1 ring-white/10">
                @foreach (['list' => 'List', 'grid' => 'Grid', 'map' => 'Map'] as $key => $label)
                    <button type="button" wire:click="setView('{{ $key }}')"
                            class="flex items-center gap-1.5 rounded-full px-4 py-1.5 font-medium transition {{ $view === $key ? 'bg-white text-ink-900' : 'text-white/80 hover:text-white' }}">
                        @if ($key === 'list')
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/></svg>
                        @elseif ($key === 'grid')
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 8.25V6Zm0 9.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25Zm9.75-9.75A2.25 2.25 0 0 1 15.75 3.75H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25A2.25 2.25 0 0 1 13.5 8.25V6Zm0 9.75A2.25 2.25 0 0 1 15.75 13.5H18A2.25 2.25 0 0 1 20.25 15.75V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z"/></svg>
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m0-8.25L3.205 4.04A1 1 0 0 0 1.75 4.928V17.66a1 1 0 0 0 .584.908l6.666 3.092M9 6.75l6 2.5m0 0L20.795 6.04A1 1 0 0 1 22.25 6.928V19.66a1 1 0 0 1-.584.908L15 23.75m0-14.5V23.75M9 15l6 2.5"/></svg>
                        @endif
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            <div class="ml-auto flex flex-wrap items-center gap-2">
                <div class="flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white/70" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                    <input type="text" wire:model.live.debounce.400ms="search" placeholder="Locality or city…"
                           class="w-44 bg-transparent text-white placeholder-white/50 focus:outline-none">
                </div>

                <div class="flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white/70" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/></svg>
                    <select wire:model.live="bedrooms" class="appearance-none bg-transparent text-white focus:outline-none">
                        <option value="" class="text-ink-900">Any beds</option>
                        @foreach ([1, 2, 3, 4] as $b)
                            <option value="{{ $b }}" class="text-ink-900">{{ $b }}+ Bed</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-sm">
                    <select wire:model.live="sort" class="appearance-none bg-transparent text-white focus:outline-none">
                        <option value="newest" class="text-ink-900">Newest first</option>
                        <option value="price_low" class="text-ink-900">Lowest price</option>
                        <option value="price_high" class="text-ink-900">Highest price</option>
                        <option value="beds_high" class="text-ink-900">Most bedrooms</option>
                    </select>
                </div>

                <button type="button" wire:loading.class="opacity-60" class="grid h-10 w-10 place-items-center rounded-full bg-brand-500 text-white shadow-lg hover:bg-brand-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Main two-column layout --}}
    <div class="mx-auto max-w-screen-2xl gap-6 px-6 py-6 lg:flex">
        {{-- Filter sidebar --}}
        <aside class="lg:w-72 lg:shrink-0">
            <div class="card sticky top-4 max-h-[calc(100vh-100px)] overflow-y-auto p-5">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-lg font-semibold">Filter by</h2>
                    <button wire:click="clearAll" class="text-sm font-medium text-red-500 hover:underline">Clear all</button>
                </div>

                <details open class="border-t border-ink-100 py-4">
                    <summary class="flex cursor-pointer items-center justify-between font-semibold">
                        Property Type
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                    </summary>
                    <div class="mt-3 space-y-2.5">
                        @foreach ($allTypes as $slug => $label)
                            <label class="flex cursor-pointer items-center gap-3 text-sm text-ink-700">
                                <input type="checkbox" value="{{ $slug }}" wire:model.live="types" class="checkbox-square">
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </details>

                <details open class="border-t border-ink-100 py-4">
                    <summary class="flex cursor-pointer items-center justify-between font-semibold">
                        Price Range
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                    </summary>
                    <div class="mt-3 space-y-2.5 text-sm text-ink-700">
                        @foreach ([
                            '0-15000' => '< Rs.15,000',
                            '15000-25000' => 'Rs.15,000 – 25,000',
                            '25000-50000' => 'Rs.25,000 – 50,000',
                            '50000-9999999' => '> Rs.50,000',
                        ] as $key => $label)
                            <label class="flex cursor-pointer items-center gap-3">
                                <input type="checkbox" value="{{ $key }}" wire:model.live="price" class="checkbox-square">
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                        <label class="flex cursor-pointer items-center gap-3">
                            <input type="checkbox" value="custom" wire:model.live="price" class="checkbox-square">
                            <span>Custom</span>
                        </label>

                        @php
                            $maxBucket = max(1, max(array_column($priceBuckets, 'count')));
                            $minSel = $min_price ?? 0;
                            $maxSel = $max_price ?? 200000;
                        @endphp
                        <div class="mt-4 rounded-lg bg-ink-50 p-3">
                            <div class="flex h-16 items-end gap-1">
                                @foreach ($priceBuckets as $b)
                                    @php
                                        $h = max(8, ($b['count'] / $maxBucket) * 100);
                                        $inRange = $b['low'] >= $minSel && ($b['high'] === null || $b['high'] <= $maxSel || $maxSel === 0);
                                    @endphp
                                    <div class="flex-1 rounded-sm {{ $inRange ? 'bg-brand-500' : 'bg-ink-200' }}" style="height: {{ $h }}%;" title="{{ $b['count'] }} listings"></div>
                                @endforeach
                            </div>
                            <div class="mt-3 flex gap-2">
                                <div class="flex items-center gap-1 rounded-full bg-white px-2.5 py-1.5 text-xs ring-1 ring-ink-200">
                                    <span class="text-ink-400">Min</span>
                                    <input type="number" placeholder="0" wire:model.live.debounce.500ms="min_price" class="w-16 bg-transparent focus:outline-none">
                                </div>
                                <div class="flex items-center gap-1 rounded-full bg-white px-2.5 py-1.5 text-xs ring-1 ring-ink-200">
                                    <span class="text-ink-400">Max</span>
                                    <input type="number" placeholder="∞" wire:model.live.debounce.500ms="max_price" class="w-16 bg-transparent focus:outline-none">
                                </div>
                            </div>
                        </div>
                    </div>
                </details>

                <details open class="border-t border-ink-100 py-4">
                    <summary class="flex cursor-pointer items-center justify-between font-semibold">
                        Amenities
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                    </summary>
                    <div class="mt-3 space-y-2.5">
                        @foreach ($allAmenities as $amenity)
                            <label class="flex cursor-pointer items-center gap-3 text-sm text-ink-700">
                                <input type="checkbox" value="{{ $amenity->slug }}" wire:model.live="amenities" class="checkbox-square">
                                <span>{{ $amenity->label }}</span>
                            </label>
                        @endforeach
                    </div>
                </details>
            </div>
        </aside>

        {{-- Results --}}
        <div class="flex-1 min-w-0">
            <div class="mb-4 flex items-center justify-between">
                <p class="text-sm text-ink-500">
                    <span class="font-semibold text-ink-900">{{ number_format($properties->total()) }}</span> rental{{ $properties->total() === 1 ? '' : 's' }} found
                    @if ($search)<span class="ml-1">for "{{ $search }}"</span>@endif
                </p>
                <div wire:loading wire:target="search,types,amenities,price,min_price,max_price,bedrooms,sort,setView" class="flex items-center gap-2 text-sm text-ink-500">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="h-4 w-4 animate-spin"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" opacity=".25"/><path fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"/></svg>
                    Updating…
                </div>
            </div>

            @if ($view === 'map')
                @include('livewire.partials.property-map', ['properties' => $properties, 'mapProperties' => $mapProperties])
            @elseif ($view === 'list')
                @include('livewire.partials.property-list', ['properties' => $properties])
            @else
                @include('livewire.partials.property-grid', ['properties' => $properties])
            @endif

            <div class="mt-8">
                {{ $properties->links() }}
            </div>
        </div>
    </div>
</div>
