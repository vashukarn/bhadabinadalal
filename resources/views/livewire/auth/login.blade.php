<div>
    <x-auth-card title="Welcome back" subtitle="Log in to manage your listings and saved properties.">
        <form wire:submit="login" class="space-y-4">
            <div>
                <label for="email" class="field-label">Email</label>
                <input id="email" type="email" wire:model.blur="email" autocomplete="email" autofocus required class="field-input" placeholder="you@example.com">
                @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="field-label">Password</label>
                <input id="password" type="password" wire:model.blur="password" autocomplete="current-password" required class="field-input">
                @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-ink-600">
                <input type="checkbox" wire:model="remember" class="checkbox-square">
                Remember me on this device
            </label>

            <button type="submit" class="btn-primary w-full justify-center py-3 text-base" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="login">Log in</span>
                <span wire:loading wire:target="login">Signing in…</span>
            </button>

            <p class="text-center text-sm text-ink-500">
                New here?
                <a href="{{ route('register') }}" class="font-medium text-brand-700 hover:underline">Create an account</a>
            </p>
        </form>
    </x-auth-card>
</div>
