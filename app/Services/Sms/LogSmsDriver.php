<?php

namespace App\Services\Sms;

use Illuminate\Support\Facades\Log;

class LogSmsDriver implements SmsService
{
    public function send(string $toPhone, string $message): void
    {
        Log::channel('single')->info('[SMS] '.$toPhone.': '.$message);
    }
}
