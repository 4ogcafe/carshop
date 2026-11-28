<?php

namespace App\Console\Commands;

use App\Models\CarListing;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class ArchiveSoldListings extends Command
{
    protected $signature = 'bakuri:archive-sold';
    protected $description = 'Archive car listings that have been sold for more than 30 days';

    public function handle(): void
    {
        $count = CarListing::where('status', 'sold')
            ->whereNotNull('sold_at')
            ->where('sold_at', '<=', Carbon::now()->subDays(30))
            ->whereNull('archived_at')
            ->update(['archived_at' => now()]);

        $this->info("Archived {$count} sold listing(s).");
    }
}
