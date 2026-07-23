<div class="mx-auto max-w-5xl px-6 py-10">
    <div class="mb-8 flex items-end justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-ink-900">
                {{ $isEdit ? 'Edit listing' : 'Post a new listing' }}
            </h1>
            <p class="mt-1 text-sm text-ink-500">
                @if (!$isEdit)
                    You can post up to {{ \App\Models\Property::MAX_PER_USER }} listings. Tell renters what makes this place special.
                @else
                    Update details, add photos, or unpublish from this form.
                @endif
            </p>
        </div>
        <a href="{{ route('owner.properties.index') }}" class="text-sm text-ink-500 hover:text-ink-900">← Back to my listings</a>
    </div>

    <form wire:submit="save" class="space-y-6">

        {{-- Section 1: Basics --}}
        <section class="card p-6">
            <h2 class="text-lg font-semibold text-ink-900">Basics</h2>
            <p class="text-xs text-ink-500">Catchy title and a clear description help your listing stand out.</p>
            <div class="mt-5 grid gap-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label for="title" class="field-label">Listing title</label>
                    <input id="title" wire:model.blur="title" type="text" class="field-input" placeholder="Sunny 2BHK in Sanepa with parking">
                    @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div class="md:col-span-2">
                    <label for="description" class="field-label">Description</label>
                    <textarea id="description" wire:model.blur="description" rows="5" class="field-input" placeholder="Newly built, south-facing, 5 mins walk to Jhamsikhel. Backup power 6 hours per day. Strict no-pet policy."></textarea>
                    @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="property_type" class="field-label">Property type</label>
                    <select id="property_type" wire:model.blur="property_type" class="field-input">
                        @foreach ($allTypes as $slug => $label)
                            <option value="{{ $slug }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="furnishing" class="field-label">Furnishing</label>
                    <select id="furnishing" wire:model.blur="furnishing" class="field-input">
                        @foreach ($allFurnishing as $slug => $label)
                            <option value="{{ $slug }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="available_for" class="field-label">Available for</label>
                    <select id="available_for" wire:model.blur="available_for" class="field-input">
                        @foreach ($allAvailableFor as $slug => $label)
                            <option value="{{ $slug }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="available_from" class="field-label">Available from</label>
                    <input id="available_from" type="date" wire:model.blur="available_from" class="field-input">
                </div>
            </div>
        </section>

        {{-- Section 2: Pricing & rooms --}}
        <section class="card p-6">
            <h2 class="text-lg font-semibold text-ink-900">Pricing &amp; rooms</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label for="rent_npr" class="field-label">Monthly rent (NPR)</label>
                    <input id="rent_npr" type="number" wire:model.blur="rent_npr" class="field-input" placeholder="25000" min="1000">
                    @error('rent_npr') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="deposit_npr" class="field-label">Security deposit (NPR)</label>
                    <input id="deposit_npr" type="number" wire:model.blur="deposit_npr" class="field-input" placeholder="optional">
                </div>
                <div>
                    <label for="area_sqft" class="field-label">Area (sqft)</label>
                    <input id="area_sqft" type="number" wire:model.blur="area_sqft" class="field-input" placeholder="optional">
                </div>
                <div>
                    <label for="bedrooms" class="field-label">Bedrooms</label>
                    <input id="bedrooms" type="number" wire:model.blur="bedrooms" min="0" max="20" class="field-input">
                </div>
                <div>
                    <label for="bathrooms" class="field-label">Bathrooms</label>
                    <input id="bathrooms" type="number" wire:model.blur="bathrooms" min="0" max="20" class="field-input">
                </div>
                <div>
                    <label for="parking_count" class="field-label">Parking spaces</label>
                    <input id="parking_count" type="number" wire:model.blur="parking_count" min="0" max="20" class="field-input">
                </div>
            </div>
        </section>

        {{-- Section 3: Location --}}
        <section class="card p-6">
            <h2 class="text-lg font-semibold text-ink-900">Location</h2>
            <p class="text-xs text-ink-500">Drag the marker on the map or type below. We use OpenStreetMap — no Google Maps key needed.</p>

            <div class="mt-5 grid gap-5 md:grid-cols-2">
                <div>
                    <label for="address_line" class="field-label">Street address</label>
                    <input id="address_line" type="text" wire:model.blur="address_line" class="field-input" placeholder="e.g., near Pulchowk Engineering College">
                    @error('address_line') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="locality" class="field-label">Locality / Tole</label>
                    <input id="locality" type="text" wire:model.blur="locality" class="field-input" placeholder="Sanepa">
                    @error('locality') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="city" class="field-label">City</label>
                    <select id="city" wire:model.live="city" class="field-input">
                        <option value="Kathmandu">Kathmandu</option>
                        <option value="Lalitpur">Lalitpur</option>
                        <option value="Bhaktapur">Bhaktapur</option>
                    </select>
                </div>
                <div>
                    <label for="district" class="field-label">District</label>
                    <input id="district" type="text" wire:model.blur="district" class="field-input">
                </div>
            </div>

            <div class="mt-5">
                <label class="field-label">Pin location on map</label>
                <div wire:ignore class="relative">
                    <div id="picker-map" class="h-80 w-full overflow-hidden rounded-xl ring-1 ring-ink-200"></div>
                    <div class="pointer-events-none absolute right-3 top-3 rounded-md bg-white/95 px-2 py-1 text-xs font-mono text-ink-600 shadow ring-1 ring-ink-200">
                        <span id="picker-coords">{{ number_format($latitude, 5) }}, {{ number_format($longitude, 5) }}</span>
                    </div>
                </div>
                <div class="mt-3 grid grid-cols-2 gap-3 md:max-w-md">
                    <div>
                        <label for="latitude" class="field-label">Latitude</label>
                        <input id="latitude" type="number" step="0.000001" wire:model.live="latitude" class="field-input">
                    </div>
                    <div>
                        <label for="longitude" class="field-label">Longitude</label>
                        <input id="longitude" type="number" step="0.000001" wire:model.live="longitude" class="field-input">
                    </div>
                </div>
            </div>
        </section>

        {{-- Section 4: Amenities --}}
        <section class="card p-6">
            <h2 class="text-lg font-semibold text-ink-900">Amenities</h2>
            <p class="text-xs text-ink-500">Pick everything that applies. Used as filters in renter search.</p>
            <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4">
                @foreach ($amenities as $amenity)
                    <label class="flex cursor-pointer items-center gap-2 rounded-lg px-3 py-2 ring-1 ring-ink-200 hover:bg-ink-50">
                        <input type="checkbox" value="{{ $amenity->id }}" wire:model="selectedAmenities" class="checkbox-square">
                        <span class="text-sm text-ink-700">{{ $amenity->label }}</span>
                    </label>
                @endforeach
            </div>
        </section>

        {{-- Section 5: Photos --}}
        <section class="card p-6">
            <h2 class="text-lg font-semibold text-ink-900">Photos</h2>
            <p class="text-xs text-ink-500">JPG/PNG, up to 5 MB each. The first photo becomes the cover; you can change the cover later.</p>

            @if (!empty($existingPhotos))
                <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4">
                    @foreach ($existingPhotos as $photo)
                        <div class="group relative aspect-[4/3] overflow-hidden rounded-lg bg-ink-100 ring-1 {{ $photo['is_cover'] ? 'ring-brand-500' : 'ring-ink-200' }}">
                            <img src="{{ $photo['url'] }}" alt="" class="h-full w-full object-cover">
                            @if ($photo['is_cover'])
                                <span class="absolute left-2 top-2 rounded-full bg-brand-500 px-2 py-0.5 text-[10px] font-semibold text-white">Cover</span>
                            @endif
                            <div class="absolute inset-x-2 bottom-2 flex gap-1 opacity-0 transition group-hover:opacity-100">
                                @unless ($photo['is_cover'])
                                    <button type="button" wire:click="setCover({{ $photo['id'] }})" class="flex-1 rounded-md bg-white/95 px-2 py-1 text-[11px] font-medium text-ink-700 shadow hover:bg-white">Set cover</button>
                                @endunless
                                <button type="button" wire:click="deletePhoto({{ $photo['id'] }})" wire:confirm="Delete this photo?" class="rounded-md bg-red-500 px-2 py-1 text-[11px] font-semibold text-white shadow hover:bg-red-600">Delete</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="mt-5">
                <label for="newPhotos" class="field-label">Upload more photos</label>
                <input id="newPhotos" type="file" wire:model="newPhotos" multiple accept="image/*"
                       class="block w-full text-sm text-ink-700 file:mr-3 file:rounded-full file:border-0 file:bg-ink-900 file:px-4 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-ink-700">
                @error('newPhotos.*') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror

                <div wire:loading wire:target="newPhotos" class="mt-2 text-xs text-ink-500">Uploading…</div>

                @if (count($newPhotos))
                    <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4">
                        @foreach ($newPhotos as $i => $photo)
                            <div class="relative aspect-[4/3] overflow-hidden rounded-lg bg-ink-100 ring-1 ring-ink-200">
                                <img src="{{ $photo->temporaryUrl() }}" alt="" class="h-full w-full object-cover">
                                <span class="absolute left-2 top-2 rounded-full bg-white px-2 py-0.5 text-[10px] font-semibold text-ink-700 shadow">New</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- Actions --}}
        <div class="card flex flex-wrap items-center justify-between gap-3 p-6">
            <p class="text-xs text-ink-500">
                By posting, you confirm you're the owner or have the owner's permission to list this property.
            </p>
            <div class="flex gap-3">
                <button type="button" wire:click="save('draft')" class="btn-ghost ring-1 ring-ink-200">Save as draft</button>
                <button type="submit" class="btn-primary px-6 py-2.5" wire:loading.attr="disabled" wire:target="save">
                    <span wire:loading.remove wire:target="save">{{ $isEdit ? 'Save changes' : 'Publish listing' }}</span>
                    <span wire:loading wire:target="save">Saving…</span>
                </button>
            </div>
        </div>
    </form>
</div>

@script
<script>
    const init = () => {
        const map = window.UnistateMap.picker('picker-map', $wire.latitude, $wire.longitude, (lat, lng) => {
            $wire.set('latitude', Number(lat.toFixed(6)));
            $wire.set('longitude', Number(lng.toFixed(6)));
            document.getElementById('picker-coords').textContent = lat.toFixed(5) + ', ' + lng.toFixed(5);
        });

        $wire.watch('latitude', () => map.setMarker($wire.latitude, $wire.longitude));
        $wire.watch('longitude', () => map.setMarker($wire.latitude, $wire.longitude));
    };
    if (window.UnistateMap?.picker) init(); else setTimeout(init, 200);
</script>
@endscript
