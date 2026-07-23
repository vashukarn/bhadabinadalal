<?php

namespace App\Console\Commands;

use App\Models\Property;
use Illuminate\Console\Command;

class ExpireStaleListings extends Command
{
    protected $signature = 'listings:expire-stale';
    protected $description = 'Mark published listings past their expires_at as expired so they drop out of public search.';

    public function handle(): int
    {
        $count = Property::query()
            ->where('status', 'published')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->update(['status' => 'expired']);

        $this->info("Expired {$count} stale listing(s).");
        return self::SUCCESS;
    }
}
