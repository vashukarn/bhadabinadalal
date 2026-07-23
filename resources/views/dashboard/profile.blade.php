@extends('layouts.app')
@section('title', 'Profile settings')

@section('content')
<x-dashboard.shell active="profile">
    <h1 class="text-2xl font-bold text-ink-900">Profile settings</h1>
    <p class="mt-1 text-sm text-ink-500">Update how you appear to other users and change your password.</p>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="card p-6">
            <h2 class="text-lg font-semibold text-ink-900">Account info</h2>
            <form method="POST" action="{{ route('dashboard.profile.update') }}" class="mt-4 space-y-4">
                @csrf @method('PATCH')
                <div>
                    <label class="field-label" for="name">Full name</label>
                    <input id="name" name="name" type="text" required value="{{ old('name', $user->name) }}" class="field-input">
                    @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="field-label" for="email">Email</label>
                    <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}" class="field-input">
                    @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="field-label">Mobile</label>
                    <input type="text" value="{{ $user->phone }}" disabled class="field-input bg-ink-50 text-ink-500">
                    <p class="mt-1 text-xs text-ink-500">
                        @if ($user->isPhoneVerified())
                            ✓ Verified · contact support to change.
                        @else
                            Not verified. <a href="{{ route('phone.verify') }}" class="font-medium text-brand-700 hover:underline">Verify now</a>
                        @endif
                    </p>
                </div>
                <button type="submit" class="btn-primary px-5 py-2.5">Save profile</button>
            </form>
        </section>

        <section class="card p-6">
            <h2 class="text-lg font-semibold text-ink-900">Change password</h2>
            <form method="POST" action="{{ route('dashboard.password.update') }}" class="mt-4 space-y-4">
                @csrf @method('PATCH')
                <div>
                    <label class="field-label" for="current_password">Current password</label>
                    <input id="current_password" name="current_password" type="password" required class="field-input">
                    @error('current_password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="field-label" for="new_password">New password</label>
                    <input id="new_password" name="new_password" type="password" required class="field-input" placeholder="At least 8 characters">
                    @error('new_password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="field-label" for="new_password_confirmation">Confirm new password</label>
                    <input id="new_password_confirmation" name="new_password_confirmation" type="password" required class="field-input">
                </div>
                <button type="submit" class="btn-primary px-5 py-2.5">Change password</button>
            </form>
        </section>
    </div>
</x-dashboard.shell>
@endsection
