<?php

namespace App\Services\Sms;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class SparrowSmsDriver implements SmsService
{
    public function __construct(
        private readonly string $token,
        private readonly string $from,
    ) {}

    public function send(string $toPhone, string $message): void
    {
        $normalized = preg_replace('/[^0-9]/', '', $toPhone);
        $normalized = preg_replace('/^977/', '', $normalized);

        $response = Http::asForm()->post('https://api.sparrowsms.com/v2/sms/', [
            'token' => $this->token,
            'from' => $this->from,
            'to' => $normalized,
            'text' => $message,
        ]);

        if (!$response->successful()) {
            Log::error('Sparrow SMS failed', ['status' => $response->status(), 'body' => $response->body()]);
            throw new RuntimeException('Failed to deliver SMS via Sparrow.');
        }
    }
}
