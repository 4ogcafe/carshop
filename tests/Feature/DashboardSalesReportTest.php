<?php

namespace Tests\Feature;

use App\Filament\Pages\Dashboard;
use App\Models\CarListing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardSalesReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_view_dashboard_and_filter_sales_report(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $this->actingAs($manager);

        CarListing::create([
            'make'           => 'Honda',
            'model'          => 'N-BOX',
            'year'           => 2021,
            'mileage'        => 25000,
            'price'          => 1100000,
            'fuel_type'      => 'gasoline',
            'transmission'   => 'at',
            'body_color'     => 'White',
            'body_type'      => 'Kei',
            'description_ja' => 'Sold Honda',
            'status'         => 'sold',
            'sold_at'        => Carbon::now()->subDays(5),
            'published'      => true,
            'created_by'     => $manager->id,
        ]);

        CarListing::create([
            'make'           => 'Toyota',
            'model'          => 'Prius',
            'year'           => 2020,
            'mileage'        => 40000,
            'price'          => 1800000,
            'fuel_type'      => 'hybrid',
            'transmission'   => 'at',
            'body_color'     => 'Silver',
            'body_type'      => 'Sedan',
            'description_ja' => 'Available Toyota',
            'status'         => 'available',
            'published'      => true,
            'created_by'     => $manager->id,
        ]);

        $this->get('/admin')->assertOk();

        Livewire::test(Dashboard::class)
            ->assertSuccessful();
    }

    public function test_manager_can_export_filtered_sales_report_csv_and_view_print_report(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $this->actingAs($manager);

        CarListing::create([
            'make'           => 'Honda',
            'model'          => 'N-BOX Custom',
            'year'           => 2021,
            'mileage'        => 25000,
            'price'          => 1250000,
            'fuel_type'      => 'gasoline',
            'transmission'   => 'at',
            'body_color'     => 'White',
            'body_type'      => 'Kei',
            'description_ja' => 'Sold Honda',
            'status'         => 'sold',
            'sold_at'        => Carbon::now()->subDays(2),
            'published'      => true,
            'created_by'     => $manager->id,
        ]);

        CarListing::create([
            'make'           => 'Toyota',
            'model'          => 'Vellfire',
            'year'           => 2018,
            'mileage'        => 70000,
            'price'          => 2500000,
            'fuel_type'      => 'gasoline',
            'transmission'   => 'at',
            'body_color'     => 'Black',
            'body_type'      => 'Minivan',
            'description_ja' => 'Sold Toyota',
            'status'         => 'sold',
            'sold_at'        => Carbon::now()->subDays(3),
            'published'      => true,
            'created_by'     => $manager->id,
        ]);

        $csvResponse = $this->get('/admin/sales-report/export?period=all&make=Honda&status=sold');
        $csvResponse->assertOk();
        $csvResponse->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $csvContent = $csvResponse->streamedContent();
        $this->assertStringContainsString('N-BOX Custom', $csvContent);
        $this->assertStringNotContainsString('Vellfire', $csvContent);

        $printResponse = $this->get('/admin/sales-report/print?period=all&make=Honda&status=sold');
        $printResponse->assertOk();
        $printResponse->assertSee('販売・在庫レポート');
        $printResponse->assertSee('N-BOX Custom');
        $printResponse->assertDontSee('Vellfire');
    }

    public function test_non_manager_cannot_access_sales_report_routes(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $this->actingAs($staff);

        $this->get('/admin/sales-report/export')->assertForbidden();
        $this->get('/admin/sales-report/print')->assertForbidden();
    }
}
