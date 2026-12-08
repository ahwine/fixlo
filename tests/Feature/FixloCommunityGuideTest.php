<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\RepairGuide;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FixloCommunityGuideTest extends TestCase
{
    use RefreshDatabase;

    public function test_guide_hierarchy_and_essentials_pages_work_end_to_end(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')->assertOk()
            ->assertSee('Handphone')
            ->assertSee('Tablet')
            ->assertSee('Laptop')
            ->assertSee('PC')
            ->assertSee('Mac')
            ->assertSee('Console')
            ->assertSee('Self-Service Essentials');

        $this->get('/guides')->assertOk()->assertSee('Console')->assertSee('Mac');
        $this->get('/guides/console')->assertOk()->assertSee('Sony')->assertSee('Nintendo');
        $this->get('/guides/console/sony')->assertOk()->assertSee('PlayStation 5');
        $this->get('/guides/console/sony/sony-playstation-5')->assertOk()
            ->assertSee('Kontribusi Komunitas')
            ->assertSee('Tulis Panduan untuk Model Ini');

        $this->get('/essentials')->assertOk()->assertSee('Obeng Presisi Phillips #000');
        $this->get('/essentials/obeng-phillips-000')->assertOk()->assertSee('Panduan yang Menggunakan');
        $this->get('/community')->assertOk()->assertSee('Segera Hadir')->assertDontSee('Diskusi contoh');
    }

    public function test_regular_user_can_submit_and_edit_own_guide_as_pending_until_admin_approves(): void
    {
        $this->seed(DatabaseSeeder::class);

        $author = User::where('email', 'user@fixlo.test')->firstOrFail();
        $otherUser = User::factory()->create(['role' => 'user']);
        $admin = User::where('email', 'admin@fixlo.test')->firstOrFail();
        $device = Device::where('slug', 'sony-playstation-5')->firstOrFail();

        // User biasa membuat panduan baru -> status harus pending & is_community true
        $createResponse = $this->actingAs($author)->post('/community/guides', [
            'device_id' => $device->id,
            'title' => 'Cara Memasang SSD M.2 Tambahan di PlayStation 5',
            'summary' => 'Panduan memasang ekspansi penyimpanan SSD NVMe Gen4 pada PS5.',
            'difficulty' => 'easy',
            'risk_level' => 'low',
            'estimated_minutes' => 20,
        ]);

        $guide = RepairGuide::where('title', 'Cara Memasang SSD M.2 Tambahan di PlayStation 5')->firstOrFail();
        $createResponse->assertRedirect(route('community.guides.edit', $guide->id));
        $this->assertTrue($guide->is_community);
        $this->assertSame('pending', $guide->status);
        $this->assertSame($author->id, $guide->user_id);

        // Pengunjung tamu dan user lain belum boleh melihat panduan berstatus pending (404)
        $this->actingAs($otherUser)->get('/repair-guides/'.$guide->slug)->assertNotFound();
        auth()->logout();
        $this->get('/repair-guides/'.$guide->slug)->assertNotFound();

        // Penulis sendiri bisa pratinjau dan menambah langkah
        $this->actingAs($author)->get('/repair-guides/'.$guide->slug)->assertOk()->assertSee('Menunggu Persetujuan Admin');
        $this->actingAs($author)->post('/community/guides/'.$guide->id.'/steps', [
            'step_number' => 1,
            'title' => 'Lepas pelat samping PS5',
            'content' => 'Geser pelat penutup samping PS5 lalu buka penutup slot SSD.',
        ])->assertRedirect();

        // User lain TIDAK boleh mengedit panduan milik author
        $this->actingAs($otherUser)->get('/community/guides/'.$guide->id.'/edit')->assertForbidden();
        $this->actingAs($otherUser)->put('/community/guides/'.$guide->id, [
            'device_id' => $device->id,
            'title' => 'Judul Dibajak',
            'summary' => 'Ringkasan',
            'difficulty' => 'easy',
            'risk_level' => 'low',
        ])->assertForbidden();

        // User biasa tetap tidak boleh mengakses CRUD perangkat admin
        $this->actingAs($author)->get('/admin/devices')->assertForbidden();

        // Admin menyetujui panduan pending -> tayang di publik
        $this->actingAs($admin)->post('/admin/guides/'.$guide->id.'/approve')->assertRedirect();

        $guide->refresh();
        $this->assertSame('published', $guide->status);

        // Sekarang pengunjung tamu bisa membuka panduan dengan badge Kontribusi Komunitas
        $this->get('/repair-guides/'.$guide->slug)
            ->assertOk()
            ->assertSee('Kontribusi Komunitas')
            ->assertSee($author->name);
    }
}
