<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\DeviceCategory;
use App\Models\TroubleshootingFlow;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FixloSeriesAndPhotoGuideTest extends TestCase
{
    use RefreshDatabase;

    public function test_legacy_laptop_and_pc_urls_redirect_and_series_layer_drills_down_to_models(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Legacy /guides/laptop* and /guides/pc* redirect 301 to /guides/laptop-pc*
        $this->get('/guides/laptop')->assertRedirect('/guides/laptop-pc');
        $this->get('/guides/pc')->assertRedirect('/guides/laptop-pc');
        $this->get('/guides/laptop/acer')->assertRedirect('/guides/laptop-pc/acer');

        // Laptop & PC > Acer has 4 Series with official product cutouts
        $this->get('/guides/laptop-pc/acer')
            ->assertOk()
            ->assertSee('Pilih Seri Acer')
            ->assertSee('Acer Nitro')
            ->assertSee('Acer Aspire')
            ->assertSee('Acer Swift')
            ->assertSee('Acer Predator')
            ->assertSee('images/devices/gaming-laptop-nitro.webp')
            ->assertSee('/guides/laptop-pc/acer/series/acer-nitro');

        // Clicking Acer Nitro opens Series page with models inside Acer Nitro
        $this->get('/guides/laptop-pc/acer/series/acer-nitro')
            ->assertOk()
            ->assertSee('Acer Nitro 5 (AN515-58)')
            ->assertSee('Acer Nitro V 15')
            ->assertSee('Acer Nitro 16');

        // Model page breadcrumb includes the Series link and shows published guides (never empty)
        $this->get('/guides/laptop-pc/acer/acer-nitro-v-15')
            ->assertOk()
            ->assertSee('/guides/laptop-pc/acer/series/acer-nitro')
            ->assertDontSee('Belum ada panduan untuk model ini.')
            ->assertSee('2 prosedur terbit');
    }

    public function test_brand_without_series_skips_series_layer_directly_to_models_with_product_images(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Handphone > Apple has null series -> renders iPhone models directly with official product images
        $this->get('/guides/handphone/apple')
            ->assertOk()
            ->assertDontSee('Kelompok Seri Model')
            ->assertSee('iPhone 16 Pro')
            ->assertSee('images/devices/iphone-16-pro.webp')
            ->assertSee('iPhone 13')
            ->assertSee('/guides/handphone/apple/iphone-13');

        // Console > Valve also skips series -> directly shows Steam Deck models
        $this->get('/guides/console/valve')
            ->assertOk()
            ->assertDontSee('Kelompok Seri Model')
            ->assertSee('Steam Deck OLED')
            ->assertSee('images/devices/steam-deck.webp');
    }

    public function test_all_five_categories_have_expected_vendors_images_guides_and_diagnostic_flows(): void
    {
        $this->seed(DatabaseSeeder::class);

        $categories = DeviceCategory::all()->keyBy('slug');
        $this->assertCount(5, $categories);
        $this->assertTrue($categories->has('laptop-pc'));

        // Handphone, Tablet, Laptop & PC, Console each have 4 distinct brands; Mac has Apple with 4 series
        foreach (['handphone', 'tablet', 'laptop-pc', 'console'] as $slug) {
            $brandCount = Device::where('device_category_id', $categories[$slug]->id)
                ->distinct('brand_id')
                ->count('brand_id');
            $this->assertSame(4, $brandCount, "Expected 4 brands in category {$slug}");
        }

        $macSeriesCount = Device::where('device_category_id', $categories['mac']->id)
            ->whereNotNull('series_slug')
            ->distinct('series_slug')
            ->count('series_slug');
        $this->assertSame(4, $macSeriesCount);

        // Every single active device has a product image AND at least 2 published repair guides
        $this->assertSame(0, Device::whereNull('image')->count(), 'Every device should have an official product image');
        $this->assertSame(
            0,
            Device::whereDoesntHave('repairGuides', fn ($q) => $q->where('status', 'published'))->count(),
            'Every device should have published repair guides'
        );

        // Every one of the 5 categories has at least 1 published troubleshooting flow
        foreach ($categories as $slug => $category) {
            $this->assertGreaterThanOrEqual(
                1,
                TroubleshootingFlow::where('device_category_id', $category->id)->where('status', 'published')->count(),
                "Expected troubleshooting flow for category {$slug}"
            );
        }
    }

    public function test_photo_based_two_column_repair_guide_renders_images_thumbnails_and_lightbox(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/repair-guides/ganti-baterai-iphone-13')
            ->assertOk()
            ->assertSee('Langkah demi Langkah (4 Tahap)')
            ->assertSee('images/guides/phone-suction-screen.jpg')
            ->assertSee('images/guides/phone-disconnect-battery.jpg')
            ->assertSee('images/guides/phone-adhesive-strips.jpg')
            ->assertSee('images/guides/phone-install-battery.jpg')
            ->assertSee('Pilihan sudut foto Langkah 1')
            ->assertSee('Tutup pratinjau foto');
    }
}
