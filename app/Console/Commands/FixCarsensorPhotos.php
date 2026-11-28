<?php

namespace App\Console\Commands;

use App\Models\CarListing;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class FixCarsensorPhotos extends Command
{
    protected $signature = 'import:fix-photos';
    protected $description = 'Re-download actual car photos (og:image + gallery) for imported Carsensor listings';

    private array $listingUrls = [
        14 => 'https://www.carsensor.net/usedcar/detail/AU7452316835/index.html',
        15 => 'https://www.carsensor.net/usedcar/detail/AU7407384866/index.html',
        16 => 'https://www.carsensor.net/usedcar/detail/AU6556665697/index.html',
        17 => 'https://www.carsensor.net/usedcar/detail/AU7407386836/index.html',
        18 => 'https://www.carsensor.net/usedcar/detail/AU7362084533/index.html',
        19 => 'https://www.carsensor.net/usedcar/detail/AU7456228423/index.html',
        20 => 'https://www.carsensor.net/usedcar/detail/AU7350942906/index.html',
        21 => 'https://www.carsensor.net/usedcar/detail/AU7384152297/index.html',
        22 => 'https://www.carsensor.net/usedcar/detail/AU7452314803/index.html',
        23 => 'https://www.carsensor.net/usedcar/detail/AU6390474624/index.html',
        24 => 'https://www.carsensor.net/usedcar/detail/AU6367931933/index.html',
        25 => 'https://www.carsensor.net/usedcar/detail/AU7361918735/index.html',
        26 => 'https://www.carsensor.net/usedcar/detail/AU6985419321/index.html',
        27 => 'https://www.carsensor.net/usedcar/detail/AU7493002298/index.html',
        28 => 'https://www.carsensor.net/usedcar/detail/AU7458690207/index.html',
    ];

    public function handle(): int
    {
        Storage::disk('public')->makeDirectory('cars');

        foreach ($this->listingUrls as $carId => $url) {
            $car = CarListing::find($carId);
            if (!$car) {
                $this->warn("Car #{$carId} not found, skipping.");
                continue;
            }

            $this->line("[{$carId}] {$car->make} {$car->model}");

            // Delete old photos from storage
            if ($car->photos) {
                foreach ($car->photos as $old) {
                    Storage::disk('public')->delete($old);
                }
            }

            $photos = $this->fetchCarPhotos($url, $carId);

            $car->photos = $photos;
            $car->save();

            $this->info("    ✓ Updated with " . count($photos) . " car photos");
            sleep(1);
        }

        $this->info("\n✅ All photos updated!");
        return 0;
    }

    private function fetchCarPhotos(string $url, int $carId): array
    {
        try {
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                'Accept-Language' => 'ja,en-US;q=0.9,en;q=0.8',
                'Referer' => 'https://www.carsensor.net/',
            ])->timeout(20)->get($url);

            if (!$response->ok()) {
                $this->warn("    HTTP {$response->status()}");
                return [];
            }

            $html = $response->body();

            // Extract vehicle ID from og:image URL
            // e.g. .../bkkn/472/535/U00054472535/U00054472535_001L.JPG
            preg_match('~ccsrpcma\.carsensor\.net/CSphoto/bkkn/\d+/\d+/(U\d+)/U\d+_001L\.[A-Z]+~i', $html, $ogMatch);
            $vehicleId = $ogMatch[1] ?? null;

            // Fallback: try gallery CDN directly
            if (!$vehicleId) {
                preg_match('~ccsrpcml\.carsensor\.net/CSphoto/ml/\d+/\d+/(U\d+)/U\d+_1_001\.jpg~i', $html, $fallbackMatch);
                $vehicleId = $fallbackMatch[1] ?? null;
            }

            if (!$vehicleId) {
                $this->warn("    No vehicle ID found in page");
                return [];
            }

            // Directory is last 6 digits split as NNN/NNN
            $digits = substr($vehicleId, -6);
            $dir1 = substr($digits, 0, 3);
            $dir2 = substr($digits, 3, 3);

            // Gallery photos: ccsrpcml CDN, {vehicleId}_{N}_001.jpg pattern
            $baseGallery = "https://ccsrpcml.carsensor.net/CSphoto/ml/{$dir1}/{$dir2}/{$vehicleId}/{$vehicleId}";

            $this->line("    Vehicle: {$vehicleId}, trying gallery photos...");

            $paths = [];
            $consecutiveFails = 0;

            // Photos 1-3 are always dealer banner images (same size ~37KB/39KB/53KB)
            for ($n = 4; $n <= 25; $n++) {
                $imgUrl = "{$baseGallery}_{$n}_001.jpg";

                try {
                    $img = Http::withHeaders([
                        'User-Agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36',
                        'Referer' => 'https://www.carsensor.net/',
                    ])->timeout(15)->get($imgUrl);

                    $size = strlen($img->body());
                    if ($img->ok() && $size > 20000) {
                        $filename = "cars/{$carId}_" . (count($paths) + 1) . ".jpg";
                        Storage::disk('public')->put($filename, $img->body());
                        $paths[] = $filename;
                        $this->line("    ↓ Photo {$n} (" . round($size / 1024) . "KB)");
                        $consecutiveFails = 0;
                    } else {
                        $consecutiveFails++;
                        $this->line("    ✗ Photo {$n} skipped (" . round($size / 1024) . "KB)");
                        if ($consecutiveFails >= 3) break;
                    }
                } catch (\Exception $e) {
                    $consecutiveFails++;
                    if ($consecutiveFails >= 3) break;
                }
                usleep(250000);
            }

            return $paths;
        } catch (\Exception $e) {
            $this->warn("    Error: " . $e->getMessage());
            return [];
        }
    }
}
