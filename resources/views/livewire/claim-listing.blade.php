<div>
    @if ($property->isUnclaimed())
        <div class="rounded-xl bg-amber-50 p-4 ring-1 ring-amber-200">
            <div class="flex items-start gap-3">
                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-amber-100 text-amber-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                </span>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-amber-900">Posted on owner's behalf</p>
                    <p class="mt-0.5 text-xs text-amber-800">
                        We added this listing from a public source. The actual owner can take ownership in 30 seconds.
                    </p>
                    @auth
                        <button wire:click="$set('open', true)" class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-amber-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-amber-800">
                            I'm the owner — claim this listing
                        </button>
                    @else
                        <a href="{{ route('login', ['redirect' => route('properties.show', $property)]) }}" class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-amber-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-amber-800">
                            Sign in to claim this listing
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    @endif

    @if ($open && $property->isUnclaimed())
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-ink-900/60 p-4" wire:keydown.escape="$set('open', false)">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
                <h3 class="text-lg font-semibold text-ink-900">Claim this listing</h3>
                <p class="mt-1 text-sm text-ink-500">
                    Prove you own this property by verifying the phone number we have on file.
                </p>

                @if ($message)
                    <div class="mt-3 rounded-lg bg-ink-50 px-3 py-2 text-sm text-ink-700">{{ $message }}</div>
                @endif

                @if ($step === 'send')
                    <div class="mt-4 space-y-3">
                        <div class="rounded-lg bg-ink-50 p-3 text-sm">
                            We'll send a 6-digit code to the number on this listing:
                            <strong class="block mt-1 text-ink-900">{{ $this->maskedPhone() }}</strong>
                        </div>
                        <p class="text-xs text-ink-500">If you don't have access to this number, this isn't your property to claim. Reach out to support.</p>
                        <div class="flex justify-end gap-2">
                            <button type="button" wire:click="$set('open', false)" class="rounded-full bg-white px-4 py-2 text-sm font-medium text-ink-700 ring-1 ring-ink-200 hover:bg-ink-50">Cancel</button>
                            <button wire:click="sendCode" class="btn-primary px-4 py-2 text-sm" wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="sendCode">Send code</span>
                                <span wire:loading wire:target="sendCode">Sending…</span>
                            </button>
                        </div>
                    </div>
                @else
                    <form wire:submit="verifyCode" class="mt-4 space-y-3">
                        <label class="field-label">6-digit code from SMS</label>
                        <input type="text" inputmode="numeric" maxlength="6" wire:model.blur="code" autofocus
                               class="field-input text-center text-2xl tracking-[0.4em] font-semibold" placeholder="000000">
                        @error('code') <p class="text-xs text-red-600">{{ $message }}</p> @enderror

                        <div class="flex justify-end gap-2">
                            <button type="button" wire:click="$set('open', false)" class="rounded-full bg-white px-4 py-2 text-sm font-medium text-ink-700 ring-1 ring-ink-200 hover:bg-ink-50">Cancel</button>
                            <button type="submit" class="btn-primary px-4 py-2 text-sm" wire:loading.attr="disabled" wire:target="verifyCode">
                                <span wire:loading.remove wire:target="verifyCode">Verify &amp; claim</span>
                                <span wire:loading wire:target="verifyCode">Verifying…</span>
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    @endif
</div>
