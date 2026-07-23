<div>
    <x-auth-card title="Create your account" subtitle="Post up to 5 properties · Save listings · Reveal owner phone numbers">
        <form wire:submit="register" class="space-y-4">
            <div>
                <label for="name" class="field-label">Full name</label>
                <input id="name" type="text" wire:model.blur="name" autocomplete="name" required class="field-input" placeholder="Ankit Mathur">
                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="field-label">Email address</label>
                <input id="email" type="email" wire:model.blur="email" autocomplete="email" required class="field-input" placeholder="you@example.com">
                @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="phone" class="field-label">Mobile number (Nepal)</label>
                <div class="flex">
                    <span class="grid place-items-center rounded-l-lg border border-r-0 border-ink-200 bg-ink-50 px-3 text-sm text-ink-500">+977</span>
                    <input id="phone" type="tel" wire:model.blur="phone" autocomplete="tel" required class="field-input rounded-l-none" placeholder="98XXXXXXXX">
                </div>
                <p class="mt-1 text-xs text-ink-500">We'll send a verification code by SMS. Required to post properties or reveal owners.</p>
                @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="field-label">Password</label>
                <input id="password" type="password" wire:model.blur="password" autocomplete="new-password" required class="field-input" placeholder="At least 8 characters">
                @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="field-label">Confirm password</label>
                <input id="password_confirmation" type="password" wire:model.blur="password_confirmation" autocomplete="new-password" required class="field-input">
            </div>

            <button type="submit" class="btn-primary w-full justify-center py-3 text-base"
                    wire:loading.attr="disabled" wire:target="register">
                <span wire:loading.remove wire:target="register">Create account</span>
                <span wire:loading wire:target="register">Creating…</span>
            </button>

            <p class="text-center text-sm text-ink-500">
                Already have an account?
                <a href="{{ route('login') }}" class="font-medium text-brand-700 hover:underline">Log in</a>
            </p>
        </form>
    </x-auth-card>
</div>
