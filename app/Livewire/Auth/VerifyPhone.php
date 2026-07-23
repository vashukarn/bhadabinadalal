<?php

namespace App\Livewire\Auth;

use App\Services\Sms\OtpService;
use Livewire\Attributes\Validate;
use Livewire\Component;
use RuntimeException;

class VerifyPhone extends Component
{
    public string $step = 'send';

    #[Validate('required|digits:6')]
    public string $code = '';

    public ?int $resendIn = null;

    public function mount()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        if (auth()->user()->isPhoneVerified()) {
            return redirect()->route('owner.properties.index');
        }
    }

    public function sendCode(OtpService $otp)
    {
        $user = auth()->user();
        $otp->send($user->phone, 'phone-verify');
        $this->step = 'verify';
        $this->resendIn = 60;
        session()->flash('flash', 'Code sent to '.$user->phone.'. Check the application log if SMS is in dev mode.');
    }

    public function verify(OtpService $otp)
    {
        $this->validate();

        $user = auth()->user();

        try {
            $ok = $otp->verify($user->phone, $this->code, 'phone-verify');
        } catch (RuntimeException $e) {
            $this->addError('code', $e->getMessage());
            return;
        }

        if (!$ok) {
            $this->addError('code', 'Invalid or expired code.');
            return;
        }

        $user->forceFill(['phone_verified_at' => now()])->save();
        session()->flash('flash', 'Phone verified. You can now post listings and reveal owner contacts.');

        return redirect()->intended(route('owner.properties.index'));
    }

    public function render()
    {
        return view('livewire.auth.verify-phone');
    }
}
