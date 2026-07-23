<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Register extends Component
{
    #[Validate('required|string|max:120')]
    public string $name = '';

    #[Validate('required|email|max:255|unique:users,email')]
    public string $email = '';

    #[Validate('required|string|min:10|max:20')]
    public string $phone = '';

    #[Validate('required|string|min:8|confirmed')]
    public string $password = '';

    public string $password_confirmation = '';

    public function register()
    {
        $this->phone = $this->normalizePhone($this->phone);

        $this->validate();

        if (User::query()->where('phone', $this->phone)->exists()) {
            $this->addError('phone', 'That phone number is already registered.');
            return;
        }

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'password' => Hash::make($this->password),
        ]);

        Auth::login($user, remember: true);
        session()->regenerate();

        return redirect()->route('phone.verify');
    }

    protected function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D/', '', $phone);
        if (str_starts_with($digits, '977') && strlen($digits) >= 12) {
            return '+'.$digits;
        }
        if (str_starts_with($digits, '9') && strlen($digits) === 10) {
            return '+977'.$digits;
        }
        if (strlen($digits) >= 10) {
            return '+'.$digits;
        }
        return $phone;
    }

    public function render()
    {
        return view('livewire.auth.register');
    }
}
