<?php

namespace App\Providers;

use App\Services\Sms\LogSmsDriver;
use App\Services\Sms\SmsService;
use App\Services\Sms\SparrowSmsDriver;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SmsService::class, function ($app): SmsService {
            $driver = config('sms.driver', 'log');
            return match ($driver) {
                'sparrow' => new SparrowSmsDriver(
                    token: (string) config('sms.sparrow.token'),
                    from: (string) config('sms.sparrow.from'),
                ),
                default => new LogSmsDriver(),
            };
        });
    }

    public function boot(): void
    {
        Paginator::useTailwind();

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
