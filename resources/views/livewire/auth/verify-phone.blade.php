<div>
    <x-auth-card title="Verify your phone" subtitle="Required to post listings, place bids and reveal owner phone numbers.">
        @if (config('firebase.enabled'))
            {{-- Firebase Phone Auth flow (client-side reCAPTCHA + SMS, server token verify) --}}
            <div x-data="firebasePhoneVerify(@js(auth()->user()->phone))" x-init="init()" class="space-y-4">
                <div class="rounded-lg bg-ink-50 px-4 py-3 text-sm text-ink-700">
                    Code will be SMS'd to <span class="font-semibold">{{ auth()->user()->phone }}</span> by Firebase.
                </div>

                <div x-show="step === 'send'">
                    <button @click="send()" :disabled="loading" class="btn-primary w-full justify-center py-3 text-base">
                        <span x-show="!loading">Send verification code</span>
                        <span x-show="loading">Sending…</span>
                    </button>
                </div>

                <div x-show="step === 'verify'" x-cloak>
                    <label class="field-label" for="fb-code">6-digit code</label>
                    <input id="fb-code" type="text" inputmode="numeric" maxlength="6" x-model="code"
                           class="field-input text-center text-2xl tracking-[0.5em] font-semibold" placeholder="000000">
                    <button @click="confirm()" :disabled="loading || code.length !== 6"
                            class="btn-primary mt-3 w-full justify-center py-3 text-base">
                        <span x-show="!loading">Verify phone</span>
                        <span x-show="loading">Verifying…</span>
                    </button>
                    <button type="button" @click="send()" :disabled="loading" class="mt-2 block w-full text-center text-sm text-brand-700 hover:underline">Didn't get it? Resend.</button>
                </div>

                <div x-show="error" x-text="error" class="rounded-lg bg-red-50 px-3 py-2 text-sm text-red-700 ring-1 ring-red-200"></div>

                {{-- Invisible reCAPTCHA target --}}
                <div id="recaptcha-container"></div>
            </div>
            @push('scripts')
            <script>
                function firebasePhoneVerify(phone) {
                    return {
                        step: 'send',
                        code: '',
                        loading: false,
                        error: '',
                        phone,
                        init() {},
                        async send() {
                            this.error = '';
                            this.loading = true;
                            try {
                                await window.BhadaFirebase.startPhoneVerification(this.phone, 'recaptcha-container');
                                this.step = 'verify';
                            } catch (e) {
                                this.error = e?.message || 'Could not send code. Try again.';
                            } finally {
                                this.loading = false;
                            }
                        },
                        async confirm() {
                            this.error = '';
                            this.loading = true;
                            try {
                                const idToken = await window.BhadaFirebase.confirmCode(this.code);
                                const result = await window.BhadaFirebase.verifyOnServer(idToken);
                                if (result.ok) {
                                    window.location.href = '{{ route('dashboard.overview') }}';
                                } else {
                                    this.error = result.error || 'Could not verify. Try again.';
                                }
                            } catch (e) {
                                this.error = e?.message || 'Invalid code.';
                            } finally {
                                this.loading = false;
                            }
                        },
                    };
                }
            </script>
            @endpush
        @else
            {{-- Fallback log-driver OTP flow (dev / pre-Firebase) --}}
            @if ($step === 'send')
                <div class="space-y-4">
                    <div class="rounded-lg bg-ink-50 px-4 py-3 text-sm text-ink-700">
                        We'll send a 6-digit code to <span class="font-semibold">{{ auth()->user()->phone }}</span>.
                    </div>
                    <button wire:click="sendCode" class="btn-primary w-full justify-center py-3 text-base" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="sendCode">Send verification code</span>
                        <span wire:loading wire:target="sendCode">Sending…</span>
                    </button>
                    <p class="text-center text-xs text-ink-500">
                        Dev mode: code goes to <code>storage/logs/laravel.log</code>.
                        Flip <code>FIREBASE_ENABLED=true</code> in .env once Firebase is set up.
                    </p>
                </div>
            @else
                <form wire:submit="verify" class="space-y-4">
                    <div>
                        <label for="code" class="field-label">6-digit verification code</label>
                        <input id="code" type="text" inputmode="numeric" maxlength="6" wire:model.blur="code" autofocus
                               class="field-input text-center text-2xl tracking-[0.5em] font-semibold" placeholder="000000">
                        @error('code') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="btn-primary w-full justify-center py-3 text-base" wire:loading.attr="disabled" wire:target="verify">
                        <span wire:loading.remove wire:target="verify">Verify phone</span>
                        <span wire:loading wire:target="verify">Verifying…</span>
                    </button>
                    <button type="button" wire:click="sendCode" class="block w-full text-center text-sm text-brand-700 hover:underline">Didn't get it? Resend code.</button>
                </form>
            @endif
        @endif
    </x-auth-card>
</div>
