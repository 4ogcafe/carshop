<?php

namespace Tests\Feature;

use App\Models\CarListing;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ProductionHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_json_ld_escapes_script_closing_tags(): void
    {
        $user = User::factory()->create();

        $car = CarListing::create([
            'make'           => 'Toyota',
            'model'          => 'Prius </script><script>alert(1)</script>',
            'year'           => 2021,
            'mileage'        => 25000,
            'price'          => 1500000,
            'fuel_type'      => 'hybrid',
            'transmission'   => 'at',
            'body_color'     => 'White',
            'body_type'      => 'Sedan',
            'description_ja' => 'Safe description </script>',
            'status'         => 'available',
            'published'      => true,
            'created_by'     => $user->id,
        ]);

        $response = $this->get("/ja/cars/{$car->id}");

        $response->assertOk();
        $this->assertStringNotContainsString('</script><script>alert(1)</script>', $response->getContent());
    }

    public function test_unpublished_car_returns_404(): void
    {
        $user = User::factory()->create();

        $car = CarListing::create([
            'make'           => 'Honda',
            'model'          => 'Fit',
            'year'           => 2019,
            'mileage'        => 40000,
            'price'          => 800000,
            'fuel_type'      => 'gasoline',
            'transmission'   => 'at',
            'body_color'     => 'Blue',
            'body_type'      => 'Hatchback',
            'description_ja' => 'Draft car',
            'status'         => 'available',
            'published'      => false,
            'created_by'     => $user->id,
        ]);

        $this->get("/ja/cars/{$car->id}")->assertNotFound();
    }

    public function test_non_manager_cannot_access_admin_panel(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $this->actingAs($staff)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_inventory_filters_by_make_and_max_price(): void
    {
        $user = User::factory()->create();

        CarListing::create([
            'make'           => 'Honda',
            'model'          => 'N-BOX',
            'year'           => 2020,
            'mileage'        => 30000,
            'price'          => 700000,
            'fuel_type'      => 'gasoline',
            'transmission'   => 'at',
            'body_color'     => 'White',
            'body_type'      => 'Kei',
            'description_ja' => 'Affordable Honda',
            'status'         => 'available',
            'published'      => true,
            'created_by'     => $user->id,
        ]);

        CarListing::create([
            'make'           => 'Toyota',
            'model'          => 'Alphard',
            'year'           => 2022,
            'mileage'        => 15000,
            'price'          => 3800000,
            'fuel_type'      => 'hybrid',
            'transmission'   => 'at',
            'body_color'     => 'Black',
            'body_type'      => 'Minivan',
            'description_ja' => 'Premium Toyota',
            'status'         => 'available',
            'published'      => true,
            'created_by'     => $user->id,
        ]);

        $this->get('/ja/cars?make=Honda&price_max=1000000')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Cars/Index')
                ->has('cars.data', 1)
                ->where('cars.data.0.model', 'N-BOX')
            );
    }

    public function test_blog_index_paginates_posts(): void
    {
        for ($i = 1; $i <= 14; $i++) {
            Post::create([
                'slug'         => "post-{$i}",
                'title_ja'     => "記事 {$i}",
                'title_en'     => "Post {$i}",
                'body_ja'      => "<p>本文 {$i}</p>",
                'body_en'      => "<p>Body {$i}</p>",
                'published'    => true,
                'published_at' => now()->subDays($i),
            ]);
        }

        $this->get('/ja/blog')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Blog/Index')
                ->has('posts', 12)
                ->where('pagination.last_page', 2)
            );
    }

    public function test_home_page_works_with_serialized_database_cache_store(): void
    {
        config(['cache.default' => 'database']);

        // First request populates cache; second request reads unserialized values
        $this->get('/ja')->assertOk();
        $this->get('/ja')->assertOk();
    }
}
