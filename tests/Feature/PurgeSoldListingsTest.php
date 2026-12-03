<?php

namespace Tests\Feature;

use App\Filament\Resources\CarListingResource\Pages\ListCarListings;
use App\Models\CarListing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PurgeSoldListingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_purge_sold_command_permanently_deletes_listings_older_than_90_days_with_files(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $user = User::factory()->create(['role' => 'manager']);

        Storage::disk('public')->put('cars/old-car-1.jpg', 'img1');
        Storage::disk('public')->put('cars/old-car-2.jpg', 'img2');
        Storage::disk('local')->put('car-pdfs/old-history.pdf', 'pdf');

        Storage::disk('public')->put('cars/recent-sold.jpg', 'img3');
        Storage::disk('public')->put('cars/available.jpg', 'img4');

        $expiredSold = CarListing::create([
            'make'                => 'Honda',
            'model'               => 'N-BOX',
            'year'                => 2019,
            'mileage'             => 50000,
            'price'               => 750000,
            'fuel_type'           => 'gasoline',
            'transmission'        => 'at',
            'body_color'          => 'White',
            'body_type'           => 'Kei',
            'description_ja'      => 'Expired sold car',
            'photos'              => ['cars/old-car-1.jpg', 'cars/old-car-2.jpg'],
            'vehicle_history_pdf' => 'car-pdfs/old-history.pdf',
            'status'              => 'sold',
            'sold_at'             => Carbon::now()->subDays(91),
            'published'           => true,
            'created_by'          => $user->id,
        ]);

        $recentSold = CarListing::create([
            'make'           => 'Toyota',
            'model'          => 'Prius',
            'year'           => 2020,
            'mileage'        => 40000,
            'price'          => 1200000,
            'fuel_type'      => 'hybrid',
            'transmission'   => 'at',
            'body_color'     => 'Silver',
            'body_type'      => 'Sedan',
            'description_ja' => 'Recent sold car',
            'photos'         => ['cars/recent-sold.jpg'],
            'status'         => 'sold',
            'sold_at'        => Carbon::now()->subDays(30),
            'published'      => true,
            'created_by'     => $user->id,
        ]);

        $available = CarListing::create([
            'make'           => 'Suzuki',
            'model'          => 'Swift',
            'year'           => 2021,
            'mileage'        => 20000,
            'price'          => 950000,
            'fuel_type'      => 'gasoline',
            'transmission'   => 'at',
            'body_color'     => 'Red',
            'body_type'      => 'Hatchback',
            'description_ja' => 'Available car',
            'photos'         => ['cars/available.jpg'],
            'status'         => 'available',
            'published'      => true,
            'created_by'     => $user->id,
        ]);

        $reservedOld = CarListing::create([
            'make'           => 'Mazda',
            'model'          => 'Demio',
            'year'           => 2018,
            'mileage'        => 60000,
            'price'          => 600000,
            'fuel_type'      => 'gasoline',
            'transmission'   => 'at',
            'body_color'     => 'Gray',
            'body_type'      => 'Hatchback',
            'description_ja' => 'Reserved car with stale sold_at',
            'status'         => 'reserved',
            'sold_at'        => Carbon::now()->subDays(120),
            'published'      => true,
            'created_by'     => $user->id,
        ]);

        $sold89Days = CarListing::create([
            'make'           => 'Nissan',
            'model'          => 'Note',
            'year'           => 2019,
            'mileage'        => 45000,
            'price'          => 780000,
            'fuel_type'      => 'hybrid',
            'transmission'   => 'at',
            'body_color'     => 'Black',
            'body_type'      => 'Hatchback',
            'description_ja' => 'Sold 89 days ago',
            'status'         => 'sold',
            'sold_at'        => Carbon::now()->subDays(89),
            'published'      => true,
            'created_by'     => $user->id,
        ]);

        $soldNoDate = CarListing::create([
            'make'           => 'Subaru',
            'model'          => 'Impreza',
            'year'           => 2017,
            'mileage'        => 70000,
            'price'          => 690000,
            'fuel_type'      => 'gasoline',
            'transmission'   => 'at',
            'body_color'     => 'Blue',
            'body_type'      => 'Sedan',
            'description_ja' => 'Sold without sold_at',
            'status'         => 'sold',
            'sold_at'        => null,
            'published'      => true,
            'created_by'     => $user->id,
        ]);

        $this->artisan('bakuri:purge-sold')
            ->assertSuccessful();

        $this->assertDatabaseMissing('car_listings', ['id' => $expiredSold->id]);
        Storage::disk('public')->assertMissing('cars/old-car-1.jpg');
        Storage::disk('public')->assertMissing('cars/old-car-2.jpg');
        Storage::disk('local')->assertMissing('car-pdfs/old-history.pdf');

        $this->assertDatabaseHas('car_listings', ['id' => $recentSold->id]);
        Storage::disk('public')->assertExists('cars/recent-sold.jpg');

        $this->assertDatabaseHas('car_listings', ['id' => $available->id]);
        Storage::disk('public')->assertExists('cars/available.jpg');

        $this->assertDatabaseHas('car_listings', ['id' => $reservedOld->id]);
        $this->assertDatabaseHas('car_listings', ['id' => $sold89Days->id]);
        $this->assertDatabaseHas('car_listings', ['id' => $soldNoDate->id]);
    }

    public function test_marking_car_sold_in_admin_shows_90_day_auto_delete_notification(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $this->actingAs($manager);

        $car = CarListing::create([
            'make'           => 'Honda',
            'model'          => 'Fit',
            'year'           => 2020,
            'mileage'        => 35000,
            'price'          => 880000,
            'fuel_type'      => 'gasoline',
            'transmission'   => 'at',
            'body_color'     => 'Blue',
            'body_type'      => 'Hatchback',
            'description_ja' => 'Test car',
            'status'         => 'available',
            'published'      => true,
            'created_by'     => $manager->id,
        ]);

        Livewire::test(ListCarListings::class)
            ->callTableAction('mark_sold', $car)
            ->assertNotified('売約済みに設定しました');

        $car->refresh();
        $this->assertSame('sold', $car->status);
        $this->assertNotNull($car->sold_at);
    }
}
