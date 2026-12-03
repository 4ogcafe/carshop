<?php

namespace App\Console\Commands;

use App\Models\CarListing;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class PurgeSoldListings extends Command
{
    protected $signature = 'bakuri:purge-sold {--days=90 : Number of days after sold_at before permanent deletion}';

    protected $description = 'Permanently delete sold car listings and their files after 90 days';

    public function handle(): int
    {
        $days = max(1, (int) $this->option('days'));
        $cutoff = Carbon::now()->subDays($days);

        $count = 0;

        CarListing::query()
            ->where('status', 'sold')
            ->whereNotNull('sold_at')
            ->where('sold_at', '<=', $cutoff)
            ->orderBy('id')
            ->chunkById(50, function ($listings) use (&$count): void {
                foreach ($listings as $listing) {
                    $listing->delete();
                    $count++;
                }
            });

        $this->info("Permanently deleted {$count} sold listing(s) older than {$days} days.");

        return self::SUCCESS;
    }
}
