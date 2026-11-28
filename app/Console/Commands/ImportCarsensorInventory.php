<?php

namespace App\Console\Commands;

use App\Models\CarListing;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class ImportCarsensorInventory extends Command
{
    protected $signature = 'import:carsensor {--dry-run : Preview without saving}';
    protected $description = 'Import Bakuri Motor inventory from Carsensor CSV data';

    private array $inventory = [
        [
            'make' => 'Honda', 'model' => 'CR-Z 1.5 Alpha Master Label 6MT',
            'year' => 2013, 'mileage' => 158000, 'price' => 680000,
            'fuel_type' => 'gasoline', 'transmission' => 'mt',
            'body_color' => 'Pearl White', 'body_type' => 'Coupe',
            'inspection_expiry' => '2028-01-31',
            'detail_url' => 'https://www.carsensor.net/usedcar/detail/AU7452316835/index.html',
            'description_ja' => 'Honda CR-Z 1.5 アルファ マスターレーベル 6MT。珍しいスポーツハイブリッドクーペ。6速マニュアルトランスミッション搭載。',
            'description_en' => 'Honda CR-Z 1.5 Alpha Master Label 6MT. Rare sport hybrid coupe with 6-speed manual transmission.',
        ],
        [
            'make' => 'Honda', 'model' => 'CR-Z 1.5 Alpha Master Label 6MT',
            'year' => 2013, 'mileage' => 153000, 'price' => 720000,
            'fuel_type' => 'gasoline', 'transmission' => 'mt',
            'body_color' => 'Pearl White', 'body_type' => 'Coupe',
            'inspection_expiry' => null,
            'detail_url' => 'https://www.carsensor.net/usedcar/detail/AU7407384866/index.html',
            'description_ja' => 'Honda CR-Z 1.5 アルファ マスターレーベル 6MT。車検整備付き・法定整備付きの安心の一台。',
            'description_en' => 'Honda CR-Z 1.5 Alpha Master Label 6MT. Includes vehicle inspection and statutory maintenance.',
        ],
        [
            'make' => 'Nissan', 'model' => 'Serena 2.0 Highway Star V Selection + Safety 4WD',
            'year' => 2015, 'mileage' => 137000, 'price' => 520000,
            'fuel_type' => 'gasoline', 'transmission' => 'at',
            'body_color' => 'Black Pearl', 'body_type' => 'Minivan',
            'inspection_expiry' => null,
            'detail_url' => 'https://www.carsensor.net/usedcar/detail/AU6556665697/index.html',
            'description_ja' => '日産 セレナ 2.0 ハイウェイスター Vセレクション＋セーフティ 4WD。ミニバンの定番モデル。安全装備充実。',
            'description_en' => 'Nissan Serena 2.0 Highway Star V Selection + Safety 4WD. Popular minivan with comprehensive safety features.',
        ],
        [
            'make' => 'Honda', 'model' => 'CR-Z 1.5 Alpha 6MT',
            'year' => 2010, 'mileage' => 142000, 'price' => 620000,
            'fuel_type' => 'gasoline', 'transmission' => 'mt',
            'body_color' => 'Pearl White', 'body_type' => 'Coupe',
            'inspection_expiry' => null,
            'detail_url' => 'https://www.carsensor.net/usedcar/detail/AU7407386836/index.html',
            'description_ja' => 'Honda CR-Z 1.5 アルファ 6MT。スポーティなハイブリッドクーペ。車検整備付き。',
            'description_en' => 'Honda CR-Z 1.5 Alpha 6MT. Sporty hybrid coupe. Includes vehicle inspection.',
        ],
        [
            'make' => 'Honda', 'model' => 'N-BOX 660 G Turbo L Package 4WD',
            'year' => 2014, 'mileage' => 130000, 'price' => 450000,
            'fuel_type' => 'gasoline', 'transmission' => 'at',
            'body_color' => 'Silver Metallic', 'body_type' => 'Kei',
            'inspection_expiry' => null,
            'detail_url' => 'https://www.carsensor.net/usedcar/detail/AU7362084533/index.html',
            'description_ja' => 'Honda N-BOX 660 G ターボ Lパッケージ 4WD。ターボエンジン搭載で力強い走り。4WDで雪道も安心。',
            'description_en' => 'Honda N-BOX 660 G Turbo L Package 4WD. Turbocharged kei car with 4WD capability.',
        ],
        [
            'make' => 'Subaru', 'model' => 'Sambar Truck 660 TB 3-way opening 4WD',
            'year' => 2002, 'mileage' => 98000, 'price' => 350000,
            'fuel_type' => 'gasoline', 'transmission' => 'mt',
            'body_color' => 'White', 'body_type' => 'Truck',
            'inspection_expiry' => null,
            'detail_url' => 'https://www.carsensor.net/usedcar/detail/AU7456228423/index.html',
            'description_ja' => 'スバル サンバートラック 660 TB 三方開 4WD。農作業・商業用途に最適な軽トラック。走行少なめ。',
            'description_en' => 'Subaru Sambar Truck 660 TB 3-way opening 4WD. Ideal kei truck for agricultural or commercial use.',
        ],
        [
            'make' => 'Honda', 'model' => 'N-BOX Custom 660 G L Honda Sensing',
            'year' => 2019, 'mileage' => 47000, 'price' => 900000,
            'fuel_type' => 'gasoline', 'transmission' => 'at',
            'body_color' => 'Brown Pearl', 'body_type' => 'Kei',
            'inspection_expiry' => '2028-04-30',
            'detail_url' => 'https://www.carsensor.net/usedcar/detail/AU7350942906/index.html',
            'description_ja' => 'Honda N-BOX カスタム 660 G L Honda Sensing。Honda Sensing安全装備搭載。走行距離少なく状態良好。',
            'description_en' => 'Honda N-BOX Custom 660 G L with Honda Sensing safety package. Low mileage, excellent condition.',
        ],
        [
            'make' => 'Honda', 'model' => 'N-BOX Custom 660 G Turbo Package',
            'year' => 2013, 'mileage' => 63000, 'price' => 650000,
            'fuel_type' => 'gasoline', 'transmission' => 'at',
            'body_color' => 'Gray Metallic', 'body_type' => 'Kei',
            'inspection_expiry' => null,
            'detail_url' => 'https://www.carsensor.net/usedcar/detail/AU7384152297/index.html',
            'description_ja' => 'Honda N-BOX カスタム 660 G ターボパッケージ。車検整備付き・法定整備付き。ターボエンジンで快適な走り。',
            'description_en' => 'Honda N-BOX Custom 660 G Turbo Package. Includes inspection and statutory maintenance.',
        ],
        [
            'make' => 'Toyota', 'model' => 'Vellfire 2.4 Z G Edition 4WD',
            'year' => 2012, 'mileage' => 132000, 'price' => 980000,
            'fuel_type' => 'gasoline', 'transmission' => 'at',
            'body_color' => 'Dark Purple Metallic', 'body_type' => 'Minivan',
            'inspection_expiry' => '2028-11-30',
            'detail_url' => 'https://www.carsensor.net/usedcar/detail/AU7452314803/index.html',
            'description_ja' => 'トヨタ ヴェルファイア 2.4 Z Gエディション 4WD。高級ミニバンの代名詞。4WDで冬道も安心。',
            'description_en' => 'Toyota Vellfire 2.4 Z G Edition 4WD. Premium minivan with 4WD for all-weather confidence.',
        ],
        [
            'make' => 'Honda', 'model' => 'N-BOX 660 G L Package 4WD',
            'year' => 2013, 'mileage' => 110000, 'price' => 400000,
            'fuel_type' => 'gasoline', 'transmission' => 'at',
            'body_color' => 'Pearl White', 'body_type' => 'Kei',
            'inspection_expiry' => null,
            'detail_url' => 'https://www.carsensor.net/usedcar/detail/AU6390474624/index.html',
            'description_ja' => 'Honda N-BOX 660 G Lパッケージ 4WD。バックカメラ付き。4WD搭載で雪道も安心。車検整備付き。',
            'description_en' => 'Honda N-BOX 660 G L Package 4WD with backup camera. 4WD for winter roads.',
        ],
        [
            'make' => 'Honda', 'model' => 'N-BOX Custom 660 G 4WD',
            'year' => 2012, 'mileage' => 126000, 'price' => 380000,
            'fuel_type' => 'gasoline', 'transmission' => 'at',
            'body_color' => 'Gray Metallic', 'body_type' => 'Kei',
            'inspection_expiry' => null,
            'detail_url' => 'https://www.carsensor.net/usedcar/detail/AU6367931933/index.html',
            'description_ja' => 'Honda N-BOX カスタム 660 G 4WD。バックカメラ・ドライブレコーダー付き。車検整備付き。',
            'description_en' => 'Honda N-BOX Custom 660 G 4WD with backup camera and dashcam. Includes vehicle inspection.',
        ],
        [
            'make' => 'Daihatsu', 'model' => 'Tanto 660 Custom X',
            'year' => 2019, 'mileage' => 75000, 'price' => 750000,
            'fuel_type' => 'gasoline', 'transmission' => 'at',
            'body_color' => 'Red Metallic', 'body_type' => 'Kei',
            'inspection_expiry' => '2027-08-31',
            'detail_url' => 'https://www.carsensor.net/usedcar/detail/AU7361918735/index.html',
            'description_ja' => 'ダイハツ タント 660 カスタムX。人気の軽スーパーハイトワゴン。ミラクルオープンドア採用。',
            'description_en' => 'Daihatsu Tanto 660 Custom X. Popular kei super-height wagon with Miracle Open Door.',
        ],
        [
            'make' => 'Honda', 'model' => 'N-BOX 660 G L Honda Sensing 4WD',
            'year' => 2018, 'mileage' => 155000, 'price' => 500000,
            'fuel_type' => 'gasoline', 'transmission' => 'at',
            'body_color' => 'Light Blue Metallic', 'body_type' => 'Kei',
            'inspection_expiry' => '2028-09-30',
            'detail_url' => 'https://www.carsensor.net/usedcar/detail/AU6985419321/index.html',
            'description_ja' => 'Honda N-BOX 660 G L Honda Sensing 4WD。Honda Sensing搭載の安全装備充実モデル。4WD。',
            'description_en' => 'Honda N-BOX 660 G L Honda Sensing 4WD. Comprehensive safety features with 4WD.',
        ],
        [
            'make' => 'Daihatsu', 'model' => 'Hijet Truck 660 Special 3-way opening 4WD',
            'year' => 2012, 'mileage' => 113000, 'price' => 450000,
            'fuel_type' => 'gasoline', 'transmission' => 'mt',
            'body_color' => 'White', 'body_type' => 'Truck',
            'inspection_expiry' => '2028-05-31',
            'detail_url' => 'https://www.carsensor.net/usedcar/detail/AU7493002298/index.html',
            'description_ja' => 'ダイハツ ハイゼットトラック 660 スペシャル 三方開 4WD。農業・商業用途に人気の軽トラック。',
            'description_en' => 'Daihatsu Hijet Truck 660 Special 3-way opening 4WD. Popular kei truck for farm or commercial use.',
        ],
        [
            'make' => 'Honda', 'model' => 'Acty Truck 660 Attack 4WD Dump',
            'year' => 2008, 'mileage' => 83000, 'price' => 650000,
            'fuel_type' => 'gasoline', 'transmission' => 'mt',
            'body_color' => 'White', 'body_type' => 'Truck',
            'inspection_expiry' => null,
            'detail_url' => 'https://www.carsensor.net/usedcar/detail/AU7458690207/index.html',
            'description_ja' => 'Honda アクティトラック 660 アタック 4WD ダンプ。ダンプ機能付きで農業・建設現場に最適。',
            'description_en' => 'Honda Acty Truck 660 Attack 4WD Dump. Dump function ideal for agricultural or construction use.',
        ],
    ];

    public function handle(): int
    {
        $admin = User::first();
        if (!$admin) {
            $this->error('No admin user found. Run migrations and seeders first.');
            return 1;
        }

        $dry = $this->option('dry-run');
        $this->info('Importing ' . count($this->inventory) . ' cars from Carsensor...');

        Storage::disk('public')->makeDirectory('cars');

        foreach ($this->inventory as $idx => $data) {
            $n = $idx + 1;
            $this->line("[$n/" . count($this->inventory) . "] {$data['make']} {$data['model']}");

            $photos = $this->fetchPhotos($data['detail_url'], $n, $dry);

            if ($dry) {
                $this->line("    Photos found: " . count($photos));
                continue;
            }

            $car = CarListing::create([
                'make'             => $data['make'],
                'model'            => $data['model'],
                'year'             => $data['year'],
                'mileage'          => $data['mileage'],
                'price'            => $data['price'],
                'fuel_type'        => $data['fuel_type'],
                'transmission'     => $data['transmission'],
                'body_color'       => $data['body_color'],
                'body_type'        => $data['body_type'],
                'inspection_expiry' => $data['inspection_expiry'],
                'condition_grade'  => null,
                'description_ja'   => $data['description_ja'],
                'description_en'   => $data['description_en'],
                'photos'           => $photos,
                'status'           => 'available',
                'published'        => true,
                'created_by'       => $admin->id,
            ]);

            $this->info("    ✓ Saved as ID #{$car->id} with " . count($photos) . " photos");
        }

        if (!$dry) {
            $this->info("\n✅ Import complete! " . count($this->inventory) . " cars added.");
        }

        return 0;
    }

    private function fetchPhotos(string $url, int $idx, bool $dry): array
    {
        try {
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36',
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                'Accept-Language' => 'ja,en;q=0.9',
                'Referer' => 'https://www.carsensor.net/',
            ])->timeout(20)->get($url);

            if (!$response->ok()) {
                $this->warn("    Could not fetch page (HTTP {$response->status()})");
                return [];
            }

            $html = $response->body();

            // Extract image URLs matching Carsensor photo pattern
            preg_match_all(
                '~https://ccsrpcml\.carsensor\.net/CSphoto/ml/\S+?\.jpg~i',
                $html,
                $matches
            );

            $imageUrls = collect($matches[0])
                ->unique()
                ->filter(fn($u) => !str_contains($u, '_S.') && !str_contains($u, 'thumbnail'))
                ->values()
                ->take(8)
                ->all();

            if (empty($imageUrls)) {
                // Fallback: try og:image
                preg_match('~<meta property="og:image" content="([^"]+)"~', $html, $og);
                if (!empty($og[1])) {
                    $imageUrls = [$og[1]];
                }
            }

            $this->line("    Found " . count($imageUrls) . " image(s)");

            if ($dry || empty($imageUrls)) {
                return [];
            }

            $paths = [];
            foreach ($imageUrls as $i => $imgUrl) {
                $ext = strtolower(pathinfo(parse_url($imgUrl, PHP_URL_PATH), PATHINFO_EXTENSION)) ?: 'jpg';
                $filename = "cars/{$idx}_" . ($i + 1) . ".{$ext}";

                try {
                    $img = Http::withHeaders([
                        'User-Agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36',
                        'Referer' => 'https://www.carsensor.net/',
                    ])->timeout(30)->get($imgUrl);

                    if ($img->ok() && strlen($img->body()) > 1000) {
                        Storage::disk('public')->put($filename, $img->body());
                        $paths[] = $filename;
                        $this->line("    Downloaded photo " . ($i + 1));
                    }
                } catch (\Exception $e) {
                    $this->warn("    Failed to download: {$imgUrl}");
                }

                usleep(300000); // 0.3s delay between image downloads
            }

            return $paths;
        } catch (\Exception $e) {
            $this->warn("    Error: " . $e->getMessage());
            return [];
        }
    }
}
