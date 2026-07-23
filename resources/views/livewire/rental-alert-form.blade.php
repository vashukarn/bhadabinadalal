<div class="card mx-auto max-w-xl p-6">
    @if ($submitted)
        <div class="text-center">
            <div class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-brand-50 text-brand-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
            </div>
            <h3 class="mt-3 text-lg font-semibold text-ink-900">You're on the list</h3>
            <p class="mt-1 text-sm text-ink-500">
                We'll email you the moment a matching rental
                @if ($localityLabel) in <strong>{{ $localityLabel }}</strong> @endif
                goes live.
            </p>
        </div>
    @else
        <div class="text-center">
            <h3 class="text-lg font-semibold text-ink-900">
                @if ($localityLabel)
                    No listings in {{ $localityLabel }} yet
                @else
                    No matches right now
                @endif
            </h3>
            <p class="mt-1 text-sm text-ink-500">
                We're brand new and adding properties daily. Drop your email and we'll alert you the moment a matching rental{{ $localityLabel ? ' in '.$localityLabel : '' }} goes live.
                @if ($existingCount > 0)
                    <span class="block mt-2 text-brand-700">
                        <strong>{{ $existingCount }}</strong> other {{ \Illuminate\Support\Str::plural('renter', $existingCount) }} {{ \Illuminate\Support\Str::plural('is', $existingCount) }} also waiting{{ $localityLabel ? ' here' : '' }}.
                    </span>
                @endif
            </p>
        </div>

        <form wire:submit="submit" class="mt-5 space-y-3">
            <div>
                <label class="field-label" for="alert-email">Email</label>
                <input id="alert-email" type="email" wire:model="email" required class="field-input" placeholder="you@example.com">
                @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="field-label" for="alert-rent">Max rent (NPR/mo)</label>
                    <input id="alert-rent" type="number" wire:model="max_rent_npr" min="1000" class="field-input" placeholder="e.g. 25000">
                    @error('max_rent_npr') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="field-label" for="alert-beds">Min bedrooms</label>
                    <input id="alert-beds" type="number" wire:model="min_bedrooms" min="1" max="10" class="field-input" placeholder="e.g. 2">
                    @error('min_bedrooms') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <button type="submit" class="btn-primary w-full justify-center py-2.5" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="submit">Notify me when listings appear</span>
                <span wire:loading wire:target="submit">Saving…</span>
            </button>

            <p class="text-center text-[11px] text-ink-500">
                We only email about matching listings. No spam, ever.
            </p>
        </form>
    @endif
</div>
