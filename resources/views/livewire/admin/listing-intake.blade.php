<div class="mx-auto max-w-5xl px-6 py-10">

    @if (session('flash'))
        <div class="mb-4 rounded-lg bg-brand-50 px-4 py-3 text-sm text-brand-800 ring-1 ring-brand-200">{{ session('flash') }}</div>
    @endif

    <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-xs font-medium uppercase tracking-wider text-brand-700">Admin · Intake</p>
            <h1 class="text-2xl font-bold text-ink-900">Smart-paste listing intake</h1>
            <p class="mt-1 text-sm text-ink-500">
                Paste any rental post from Facebook, WhatsApp, Hamrobazar or a classified.
                Claude extracts the fields — you tweak and publish as a posted-on-behalf listing.
            </p>
        </div>
        @if ($hasParsed)
            <button wire:click="resetAll" class="rounded-full bg-white px-4 py-2 text-sm font-medium text-ink-700 ring-1 ring-ink-200 hover:bg-ink-50">Start over</button>
        @endif
    </div>

    {{-- Step 1: paste --}}
    <section class="card p-6">
        <h2 class="text-base font-semibold text-ink-900">1 · Paste the raw post</h2>
        <p class="mt-1 text-xs text-ink-500">English, Nepali (Devanagari), or romanized Nepali all work. Include the phone number if it's there.</p>
        <textarea wire:model.blur="rawText" rows="8"
                  class="field-input mt-3 font-mono text-sm"
                  placeholder="Example:&#10;2 BHK flat for rent in Sanepa, 1st floor of 3-storey building. Modular kitchen, attached bathroom, parking for 1 car, 24 hours water, inverter backup.&#10;Rent: 25000/month, deposit 50000.&#10;Family only.&#10;Call 9812345678"></textarea>

        @if ($parseError)
            <p class="mt-2 rounded-lg bg-red-50 px-3 py-2 text-sm text-red-700 ring-1 ring-red-200">{{ $parseError }}</p>
        @endif

        <div class="mt-3 flex items-center gap-3">
            <button wire:click="parseText" wire:loading.attr="disabled" wire:target="parseText"
                    class="btn-primary px-5 py-2.5">
                <span wire:loading.remove wire:target="parseText">Parse with Claude</span>
                <span wire:loading wire:target="parseText">Parsing…</span>
            </button>
            @if ($confidence)
                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium
                    {{ $confidence === 'high' ? 'bg-brand-50 text-brand-800 ring-1 ring-brand-200' : '' }}
                    {{ $confidence === 'medium' ? 'bg-amber-50 text-amber-800 ring-1 ring-amber-200' : '' }}
                    {{ $confidence === 'low' ? 'bg-red-50 text-red-700 ring-1 ring-red-200' : '' }}">
                    Confidence: {{ ucfirst($confidence) }}
                </span>
            @endif
        </div>
    </section>

    @if ($hasParsed)
        {{-- Step 2: review --}}
        <section class="card mt-6 p-6">
            <h2 class="text-base font-semibold text-ink-900">2 · Review &amp; tweak</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="field-label">Title</label>
                    <input type="text" wire:model.blur="title" class="field-input">
                    @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="field-label">Description</label>
                    <textarea wire:model.blur="description" rows="5" class="field-input"></textarea>
                    @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="field-label">Type</label>
                    <select wire:model.blur="property_type" class="field-input">
                        @foreach ($allTypes as $slug => $label)
                            <option value="{{ $slug }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="field-label">Furnishing</label>
                    <select wire:model.blur="furnishing" class="field-input">
                        @foreach ($allFurnishing as $slug => $label)
                            <option value="{{ $slug }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="field-label">Available for</label>
                    <select wire:model.blur="available_for" class="field-input">
                        @foreach ($allAvailableFor as $slug => $label)
                            <option value="{{ $slug }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="field-label">Monthly rent (NPR)</label>
                    <input type="number" wire:model.blur="rent_npr" min="1000" class="field-input">
                    @error('rent_npr') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="field-label">Deposit (NPR, optional)</label>
                    <input type="number" wire:model.blur="deposit_npr" class="field-input">
                </div>
                <div>
                    <label class="field-label">Area (sqft, optional)</label>
                    <input type="number" wire:model.blur="area_sqft" class="field-input">
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="field-label">Beds</label>
                        <input type="number" wire:model.blur="bedrooms" min="0" max="20" class="field-input">
                    </div>
                    <div>
                        <label class="field-label">Baths</label>
                        <input type="number" wire:model.blur="bathrooms" min="0" max="20" class="field-input">
                    </div>
                    <div>
                        <label class="field-label">Park</label>
                        <input type="number" wire:model.blur="parking_count" min="0" max="20" class="field-input">
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label class="field-label">Address line</label>
                    <input type="text" wire:model.blur="address_line" class="field-input">
                    @error('address_line') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="field-label">Locality / Tole</label>
                    <input type="text" wire:model.blur="locality" class="field-input">
                    @error('locality') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="field-label">City</label>
                    <select wire:model.blur="city" class="field-input">
                        <option value="Kathmandu">Kathmandu</option>
                        <option value="Lalitpur">Lalitpur</option>
                        <option value="Bhaktapur">Bhaktapur</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="field-label">Owner phone (required for the claim flow)</label>
                    <input type="tel" wire:model.blur="original_phone" placeholder="+9779812345678" class="field-input">
                    @error('original_phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    <p class="mt-1 text-[11px] text-ink-500">The owner will OTP this number to claim the listing later.</p>
                </div>
                <div>
                    <label class="field-label">Latitude</label>
                    <input type="number" step="0.000001" wire:model.blur="latitude" class="field-input">
                </div>
                <div>
                    <label class="field-label">Longitude</label>
                    <input type="number" step="0.000001" wire:model.blur="longitude" class="field-input">
                </div>
            </div>

            <div class="mt-6">
                <label class="field-label">Amenities</label>
                <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 md:grid-cols-4">
                    @foreach ($allAmenities as $amenity)
                        <label class="flex cursor-pointer items-center gap-2 rounded-lg px-3 py-2 ring-1 ring-ink-200 hover:bg-ink-50">
                            <input type="checkbox" value="{{ $amenity->slug }}" wire:model="selectedAmenitySlugs" class="checkbox-square">
                            <span class="text-sm text-ink-700">{{ $amenity->label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="mt-6">
                <label class="field-label">Photos (optional)</label>
                <input type="file" wire:model="photos" multiple accept="image/*"
                       class="block w-full text-sm text-ink-700 file:mr-3 file:rounded-full file:border-0 file:bg-ink-900 file:px-4 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-ink-700">
                @error('photos.*') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                @if (count($photos))
                    <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4">
                        @foreach ($photos as $photo)
                            <div class="aspect-[4/3] overflow-hidden rounded-lg bg-ink-100">
                                <img src="{{ $photo->temporaryUrl() }}" alt="" class="h-full w-full object-cover">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <div class="mt-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-ink-50 p-5">
            <p class="text-xs text-ink-600">
                Publishing creates a <strong>posted-on-behalf</strong> listing owned by the system user.
                The actual owner can claim it later via OTP on the public listing page.
            </p>
            <button wire:click="publish" class="btn-primary px-6 py-2.5" wire:loading.attr="disabled" wire:target="publish">
                <span wire:loading.remove wire:target="publish">Publish as posted-on-behalf</span>
                <span wire:loading wire:target="publish">Publishing…</span>
            </button>
        </div>
    @endif
</div>
