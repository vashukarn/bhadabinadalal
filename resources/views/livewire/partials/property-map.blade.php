<div class="grid gap-4 lg:grid-cols-5">
    <div class="lg:col-span-2 max-h-[calc(100vh-180px)] space-y-3 overflow-y-auto pr-1">
        @if ($properties->isEmpty())
            <p class="rounded-xl bg-white p-8 text-center text-sm text-ink-500 shadow-sm">No rentals in this map area. Try zooming out.</p>
        @else
            @foreach ($properties as $property)
                @php $cover = $property->coverPhotoUrl(); @endphp
                <a href="{{ route('properties.show', $property) }}"
                   class="card group flex overflow-hidden">
                    <div class="relative aspect-square w-28 shrink-0 bg-ink-100">
                        @if ($cover)
                            <img src="{{ $cover }}" alt="{{ $property->title }}" loading="lazy" class="h-full w-full object-cover">
                        @endif
                    </div>
                    <div class="flex flex-1 flex-col justify-between gap-1 p-3">
                        <div>
                            <h4 class="line-clamp-1 text-sm font-semibold text-ink-900">{{ $property->title }}</h4>
                            <p class="line-clamp-1 text-xs text-ink-500">{{ $property->locality }}, {{ $property->city }}</p>
                        </div>
                        <div class="flex items-end justify-between">
                            <div class="text-sm font-semibold text-ink-900">Rs. {{ number_format($property->rent_npr) }}<span class="ml-0.5 text-xs font-normal text-ink-500">/mo</span></div>
                            <div class="flex items-center gap-1 text-xs text-ink-500">
                                <span>{{ $property->bedrooms }}b</span>·<span>{{ $property->bathrooms }}ba</span>
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        @endif
    </div>

    <div class="lg:col-span-3">
        <div id="property-map" wire:ignore class="h-[calc(100vh-180px)] rounded-2xl shadow-sm ring-1 ring-ink-100"></div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('livewire:navigated', () => initBrowserMap());
    document.addEventListener('livewire:init', () => initBrowserMap());
    document.addEventListener('DOMContentLoaded', () => initBrowserMap());

    function initBrowserMap() {
        const el = document.getElementById('property-map');
        if (!el || el.dataset.bound) return;
        el.dataset.bound = '1';

        const data = @json($mapProperties ?? []);
        const browser = window.UnistateMap.create('property-map', data, {
            onMove: (bounds) => {
                @this.call('mapMoved', bounds.south, bounds.west, bounds.north, bounds.east);
            },
        });
    }
</script>
@endpush
