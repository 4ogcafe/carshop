<?php

namespace Tests\Feature;

use App\Models\CarListing;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_outputs_deduplicated_inertia_meta_and_social_tags(): void
    {
        SiteSetting::set('hero_headline_ja', '信頼と実績の中古車専門店');

        $response = $this->get('/ja');

        $response->assertOk();
        $html = $response->getContent();

        $this->assertStringContainsString('<link inertia="canonical" rel="canonical"', $html);
        $this->assertStringContainsString('<meta inertia="twitter:card" name="twitter:card" content="summary_large_image"', $html);
        $this->assertStringContainsString('<meta inertia="og:site_name" property="og:site_name"', $html);
        $this->assertStringContainsString('carsensor.net/shop/tochigi/329057001/#contents', $html);
        $this->assertStringContainsString('<h1>信頼と実績の中古車専門店</h1>', $html);
    }

    public function test_inventory_pagination_preserves_page_in_canonical_while_filters_strip_query(): void
    {
        $this->get('/ja/cars?page=2')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('seo.canonical', url('/ja/cars').'?page=2')
            );

        $this->get('/ja/cars?make=Honda&page=2')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('seo.canonical', url('/ja/cars'))
            );
    }

    public function test_sitemap_renders_valid_xml_with_car_lastmod(): void
    {
        $user = User::factory()->create();

        CarListing::create([
            'make'           => 'Honda',
            'model'          => 'N-BOX',
            'year'           => 2021,
            'mileage'        => 20000,
            'price'          => 1100000,
            'fuel_type'      => 'gasoline',
            'transmission'   => 'at',
            'body_color'     => 'White',
            'body_type'      => 'Kei',
            'description_ja' => 'テスト',
            'status'         => 'available',
            'published'      => true,
            'created_by'     => $user->id,
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $this->assertStringContainsString('<urlset', $response->getContent());
        $this->assertStringContainsString('/ja/cars/', $response->getContent());
    }
}
