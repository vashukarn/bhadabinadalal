<?php

namespace App\Services\Sms;

use App\Models\OtpCode;
use Carbon\CarbonImmutable;
use RuntimeException;

class OtpService
{
    public function __construct(private readonly SmsService $sms) {}

    public function send(string $phone, string $purpose = 'login'): OtpCode
    {
        OtpCode::where('phone', $phone)
            ->where('purpose', $purpose)
            ->whereNull('consumed_at')
            ->update(['consumed_at' => now()]);

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $otp = OtpCode::create([
            'phone' => $phone,
            'code' => $code,
            'purpose' => $purpose,
            'expires_at' => CarbonImmutable::now()->addMinutes(10),
            'created_at' => now(),
        ]);

        $brand = config('app.name', 'BhadaBinaDalal');
        $this->sms->send($phone, "Your {$brand} verification code is {$code}. Valid for 10 minutes.");

        return $otp;
    }

    public function verify(string $phone, string $code, string $purpose = 'login'): bool
    {
        $otp = OtpCode::where('phone', $phone)
            ->where('purpose', $purpose)
            ->whereNull('consumed_at')
            ->latest('id')
            ->first();

        if (!$otp || $otp->isExpired()) {
            return false;
        }

        if ($otp->attempts >= 5) {
            throw new RuntimeException('Too many attempts. Request a new code.');
        }

        $otp->increment('attempts');

        if (!hash_equals($otp->code, $code)) {
            return false;
        }

        $otp->update(['consumed_at' => now()]);
        return true;
    }
}
