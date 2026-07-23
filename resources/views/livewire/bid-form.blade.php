<div class="space-y-3">
    @if (session('bid_flash'))
        <div class="rounded-lg bg-brand-50 px-3 py-2 text-xs text-brand-800 ring-1 ring-brand-200">
            {{ session('bid_flash') }}
        </div>
    @endif

    @guest
        <a href="{{ route('login', ['redirect' => route('properties.show', $property)]) }}" class="btn-primary w-full justify-center py-2.5">
            Sign in to make an offer
        </a>
        <p class="text-xs text-ink-500">
            Propose your own rent, move-in date and a short note. Owners reply directly.
        </p>
    @endguest

    @auth
        @if (auth()->id() === $property->owner_id)
            <div class="rounded-lg bg-ink-50 px-3 py-3 text-xs text-ink-600">
                This is your own listing. <a href="{{ route('dashboard.bids.received') }}" class="font-semibold text-brand-700 hover:underline">See bids received →</a>
            </div>
        @elseif (!$bid)
            <form wire:submit="submit" class="space-y-3">
                <div>
                    <label class="field-label">Your offer (NPR / month)</label>
                    <input type="number" wire:model="proposed_rent_npr" min="1000" class="field-input" required>
                    @error('proposed_rent_npr') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    <p class="mt-1 text-[11px] text-ink-500">Listed at Rs. {{ number_format($property->rent_npr) }}/mo</p>
                </div>
                <div>
                    <label class="field-label">Preferred move-in date <span class="text-ink-400 font-normal">(optional)</span></label>
                    <input type="date" wire:model="proposed_move_in" class="field-input">
                </div>
                <div>
                    <label class="field-label">Note to owner (optional)</label>
                    <textarea wire:model="message" rows="2" maxlength="1000" class="field-input" placeholder="Family of 4, working professionals, can move in within a week."></textarea>
                </div>
                <button type="submit" class="btn-primary w-full justify-center py-2.5" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="submit">Send offer to owner</span>
                    <span wire:loading wire:target="submit">Sending…</span>
                </button>
                <p class="text-[11px] text-ink-500 text-center">No money changes hands. Owner sees your name, phone &amp; offer.</p>
            </form>
        @elseif ($bid->status === 'pending')
            <div class="rounded-xl bg-ink-50 p-4 text-sm">
                <p class="font-semibold text-ink-900">Offer sent — awaiting owner</p>
                <p class="mt-1 text-xs text-ink-500">Sent {{ $bid->created_at->diffForHumans() }}</p>
                <div class="mt-3 space-y-1 text-xs text-ink-600">
                    <p><span class="text-ink-400">Your offer:</span> <strong class="text-ink-900">Rs. {{ number_format($bid->proposed_rent_npr) }}/mo</strong></p>
                    @if ($bid->proposed_move_in)<p><span class="text-ink-400">Move-in:</span> {{ $bid->proposed_move_in->format('d M Y') }}</p>@endif
                </div>
                <button wire:click="withdraw" wire:confirm="Withdraw this offer?" class="mt-3 text-xs font-medium text-red-600 hover:underline">Withdraw offer</button>
            </div>
        @elseif ($bid->status === 'countered')
            <div class="rounded-xl bg-amber-50 p-4 text-sm ring-1 ring-amber-200">
                <p class="font-semibold text-ink-900">Owner countered your offer</p>
                <div class="mt-3 space-y-1 text-xs text-ink-700">
                    <p><span class="text-ink-500">You offered:</span> Rs. {{ number_format($bid->proposed_rent_npr) }}/mo</p>
                    <p><span class="text-ink-500">Owner asks:</span> <strong class="text-ink-900">Rs. {{ number_format($bid->counter_amount) }}/mo</strong></p>
                    @if ($bid->counter_message)<p class="mt-2 rounded bg-white p-2 text-ink-700">"{{ $bid->counter_message }}"</p>@endif
                </div>
                <div class="mt-3 flex gap-2">
                    <button wire:click="acceptCounter" class="btn-primary flex-1 justify-center py-2 text-xs">Accept Rs. {{ number_format($bid->counter_amount) }}</button>
                    <button wire:click="rejectCounter" class="rounded-full bg-white px-3 py-2 text-xs font-medium text-ink-700 ring-1 ring-ink-200 hover:bg-ink-50">Decline</button>
                </div>
            </div>
        @elseif ($bid->status === 'accepted')
            <div class="rounded-xl bg-brand-50 p-4 text-sm ring-1 ring-brand-200">
                <p class="font-semibold text-brand-800">🎉 Offer accepted at Rs. {{ number_format($bid->proposed_rent_npr) }}/mo</p>
                <p class="mt-1 text-xs text-brand-700">Owner contact is unlocked below.</p>
            </div>
        @elseif ($bid->status === 'rejected')
            <div class="rounded-xl bg-red-50 p-4 text-sm ring-1 ring-red-200">
                <p class="font-semibold text-ink-900">Owner declined your offer</p>
                <p class="mt-1 text-xs text-ink-600">You can submit a new offer below.</p>
                <button wire:click="$set('bid', null)" class="mt-3 btn-primary px-4 py-1.5 text-xs">Send a new offer</button>
            </div>
        @elseif ($bid->status === 'withdrawn')
            <div class="rounded-xl bg-ink-50 p-3 text-xs text-ink-500">
                You withdrew this offer.
            </div>
            <button wire:click="$set('bid', null)" class="btn-primary w-full justify-center py-2 text-xs">Make a new offer</button>
        @endif
    @endauth
</div>
