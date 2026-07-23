<?php

namespace App\Services\Sms;

interface SmsService
{
    public function send(string $toPhone, string $message): void;
}
