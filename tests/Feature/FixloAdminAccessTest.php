<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Device;
use App\Models\DeviceCategory;
use App\Models\Part;
use App\Models\Problem;
use App\Models\RepairGuide;
use App\Models\ServiceCenter;
use App\Models\Tool;
use App\Models\TroubleshootingFlow;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FixloAdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_user_cannot_access_admin_routes(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_can_access_dashboard_and_all_crud_pages(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@fixlo.test')->firstOrFail();

        $category = DeviceCategory::firstOrFail();
        $brand = Brand::firstOrFail();
        $device = Device::where('slug', 'apple-iphone-13')->first() ?? Device::firstOrFail();
        $problem = Problem::firstOrFail();
        $guide = RepairGuide::where('slug', 'ganti-baterai-iphone-13')->firstOrFail();
        $flow = TroubleshootingFlow::firstOrFail();
        $tool = Tool::firstOrFail();
        $part = Part::firstOrFail();
        $sc = ServiceCenter::firstOrFail();

        $this->actingAs($admin)->get('/admin')
            ->assertOk()
            ->assertSee('Ringkasan Data Fixlo')
            ->assertSee('Model per Kategori Perangkat')
            ->assertSee('Sebaran Prosedur per Kategori')
            ->assertSee('Status Publikasi Panduan')
            ->assertSee('Jejak Pembaruan Katalog')
            ->assertSee('adminFloatingTip', false)
            ->assertSee('data-tip-title=', false)
            ->assertSee('data-tip-swatch=', false);

        // 1. Kategori
        $this->actingAs($admin)->get('/admin/categories')->assertOk()->assertSee('Kategori Perangkat');
        $this->actingAs($admin)->get('/admin/categories/create')->assertOk()->assertSee('Tambah Kategori Perangkat');
        $this->actingAs($admin)->get("/admin/categories/{$category->id}/edit")->assertOk()->assertSee($category->name);

        // 2. Merek
        $this->actingAs($admin)->get('/admin/brands')->assertOk()->assertSee('Merek Perangkat');
        $this->actingAs($admin)->get('/admin/brands/create')->assertOk()->assertSee('Tambah Merek Perangkat');
        $this->actingAs($admin)->get("/admin/brands/{$brand->id}/edit")->assertOk()->assertSee($brand->name);

        // 3. Perangkat
        $this->actingAs($admin)->get('/admin/devices')->assertOk()->assertSee('Perangkat Gadget');
        $this->actingAs($admin)->get('/admin/devices/create')->assertOk()->assertSee('Tambah Model Perangkat');
        $this->actingAs($admin)->get("/admin/devices/{$device->id}/edit")->assertOk()->assertSee($device->name);

        // 4. Masalah Umum
        $this->actingAs($admin)->get('/admin/problems')->assertOk()->assertSee('Masalah Umum Perangkat');
        $this->actingAs($admin)->get('/admin/problems/create')->assertOk()->assertSee('Tambah Masalah Umum');
        $this->actingAs($admin)->get("/admin/problems/{$problem->id}/edit")->assertOk()->assertSee($problem->name);

        // 5. Panduan Servis
        $this->actingAs($admin)->get('/admin/guides')->assertOk()->assertSee('Cara Mengganti Baterai iPhone 13');
        $this->actingAs($admin)->get('/admin/guides/create')->assertOk()->assertSee('Tambah Panduan Servis Resmi');
        $this->actingAs($admin)->get("/admin/guides/{$guide->id}/edit")->assertOk()->assertSee($guide->title);

        // 6. Alur Diagnosa
        $this->actingAs($admin)->get('/admin/troubleshoot')->assertOk()->assertSee('Diagnosa Baterai');
        $this->actingAs($admin)->get('/admin/troubleshoot/create')->assertOk()->assertSee('Tambah Alur Diagnosa');
        $this->actingAs($admin)->get("/admin/troubleshoot/{$flow->id}/edit")->assertOk()->assertSee($flow->name);

        // 7. Perkakas
        $this->actingAs($admin)->get('/admin/tools')->assertOk()->assertSee('Perkakas Servis');
        $this->actingAs($admin)->get('/admin/tools/create')->assertOk()->assertSee('Tambah Perkakas Servis');
        $this->actingAs($admin)->get("/admin/tools/{$tool->id}/edit")->assertOk()->assertSee($tool->name);

        // 8. Suku Cadang
        $this->actingAs($admin)->get('/admin/parts')->assertOk()->assertSee('Suku Cadang (Sparepart)');
        $this->actingAs($admin)->get('/admin/parts/create')->assertOk()->assertSee('Tambah Suku Cadang');
        $this->actingAs($admin)->get("/admin/parts/{$part->id}/edit")->assertOk()->assertSee($part->name);

        // 9. Service Center
        $this->actingAs($admin)->get('/admin/service-centers')->assertOk()->assertSee('Service Center Resmi & Authorized');
        $this->actingAs($admin)->get('/admin/service-centers/create')->assertOk()->assertSee('Tambah Service Center');
        $this->actingAs($admin)->get("/admin/service-centers/{$sc->id}/edit")->assertOk()->assertSee($sc->name);

        // 10. Pengguna
        $this->actingAs($admin)->get('/admin/users')->assertOk()->assertSee('Manajemen Akun Pengguna');
        $this->actingAs($admin)->get('/admin/users/create')->assertOk()->assertSee('Tambah Akun Pengguna');
        $this->actingAs($admin)->get("/admin/users/{$admin->id}/edit")->assertOk()->assertSee($admin->email);
    }

    public function test_authenticated_user_can_save_guide_and_view_on_dashboard(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::where('email', 'user@fixlo.test')->firstOrFail();
        $guide = RepairGuide::where('slug', 'ganti-baterai-iphone-13')->firstOrFail();

        $this->actingAs($user)
            ->post('/repair-guides/'.$guide->id.'/save')
            ->assertRedirect();

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('id="header-search-input"', false)
            ->assertDontSee('fonts.bunny.net', false)
            ->assertSee($guide->title);
    }
}
