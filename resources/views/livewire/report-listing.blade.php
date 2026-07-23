<div>
    @if (session('flash'))
        <div class="mb-3 rounded-lg bg-brand-50 px-3 py-2 text-xs text-brand-800 ring-1 ring-brand-200">{{ session('flash') }}</div>
    @endif

    @if ($alreadyReported)
        <button type="button" disabled class="inline-flex items-center gap-1.5 rounded-full bg-ink-100 px-3 py-1.5 text-xs font-medium text-ink-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
            Reported — under review
        </button>
    @else
        <button type="button" wire:click="$set('open', true)" class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1.5 text-xs font-medium text-ink-600 ring-1 ring-ink-200 hover:bg-ink-50">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M3 21v-6m0 0 2.77-.693a9 9 0 0 1 6.208.682l.108.054a9 9 0 0 0 6.086.71l3.114-.732a48.524 48.524 0 0 1-.005-10.499l-3.11.732a9 9 0 0 1-6.085-.711l-.108-.054a9 9 0 0 0-6.208-.682L3 4.5M3 15V4.5"/></svg>
            Report this listing
        </button>
    @endif

    @if ($open)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-ink-900/60 p-4" wire:keydown.escape="$set('open', false)">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
                <h3 class="text-lg font-semibold text-ink-900">Report this listing</h3>
                <p class="mt-1 text-sm text-ink-500">Help keep {{ config('app.name') }} broker-free. Reports are anonymous to the owner.</p>

                <form wire:submit="submit" class="mt-4 space-y-3">
                    <div class="space-y-2">
                        @foreach ($reasons as $key => $label)
                            <label class="flex cursor-pointer items-start gap-2.5 rounded-lg p-2 ring-1 ring-ink-200 hover:bg-ink-50 has-checked:bg-brand-50 has-checked:ring-brand-300">
                                <input type="radio" name="reason" value="{{ $key }}" wire:model.live="reason" class="mt-1 h-4 w-4 text-brand-500 focus:ring-brand-400">
                                <span class="text-sm text-ink-700">{{ $label }}</span>
                            </label>
                        @endforeach
                        @error('reason') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="field-label">Details <span class="text-ink-400 font-normal">(optional)</span></label>
                        <textarea wire:model="message" rows="3" maxlength="1000" class="field-input" placeholder="Anything we should know?"></textarea>
                    </div>

                    <div class="mt-2 flex justify-end gap-2">
                        <button type="button" wire:click="$set('open', false)" class="rounded-full bg-white px-4 py-2 text-sm font-medium text-ink-700 ring-1 ring-ink-200 hover:bg-ink-50">Cancel</button>
                        <button type="submit" class="btn-primary px-4 py-2 text-sm" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="submit">Submit report</span>
                            <span wire:loading wire:target="submit">Sending…</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
