<?php

namespace App\Livewire;

use App\Models\Property;
use App\Services\Sms\OtpService;
use Livewire\Attributes\Validate;
use Livewire\Component;
use RuntimeException;

class ClaimListing extends Component
{
    public Property $property;
    public bool $open = false;
    public string $step = 'send';

    #[Validate(['required', 'digits:6'])]
    public string $code = '';

    public string $message = '';

    public function mount(Property $property): void
    {
        $this->property = $property;
    }

    public function sendCode(OtpService $otp)
    {
        if (!auth()->check()) {
            return redirect()->route('login', ['redirect' => route('properties.show', $this->property)]);
        }
        if (!$this->property->isUnclaimed()) {
            $this->message = 'This listing has already been claimed.';
            return;
        }
        if (!$this->property->original_phone) {
            $this->message = 'This listing has no phone number on file. Contact support.';
            return;
        }

        $otp->send($this->property->original_phone, 'claim:'.$this->property->id);
        $this->step = 'verify';
        $this->message = 'Code sent to '.$this->maskedPhone().'. Check the application log in dev mode.';
    }

    public function verifyCode(OtpService $otp)
    {
        $this->validate();
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        if (!$this->property->isUnclaimed()) {
            $this->message = 'Already claimed.';
            return;
        }

        try {
            $ok = $otp->verify($this->property->original_phone, $this->code, 'claim:'.$this->property->id);
        } catch (RuntimeException $e) {
            $this->addError('code', $e->getMessage());
            return;
        }

        if (!$ok) {
            $this->addError('code', 'Invalid or expired code.');
            return;
        }

        $user = auth()->user();

        if (!$user->canPostMoreProperties()) {
            $this->message = "You'd hit your ".Property::MAX_PER_USER."-listing cap. Delete or unpublish another listing first.";
            return;
        }

        $this->property->forceFill([
            'owner_id' => $user->id,
            'posted_on_behalf' => false,
            'claimed_at' => now(),
        ])->save();

        if (!$user->isPhoneVerified()) {
            $user->forceFill(['phone' => $user->phone ?: $this->property->original_phone, 'phone_verified_at' => now()])->save();
        }

        session()->flash('flash', "You now own this listing. Edit it from your dashboard.");
        return redirect()->route('dashboard.listings');
    }

    public function maskedPhone(): string
    {
        $p = preg_replace('/\D/', '', (string) $this->property->original_phone);
        if (strlen($p) < 4) return '*****';
        return str_repeat('*', max(0, strlen($p) - 4)).substr($p, -4);
    }

    public function render()
    {
        return view('livewire.claim-listing');
    }
}
