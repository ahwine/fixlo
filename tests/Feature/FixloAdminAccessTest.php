<?php

namespace Tests\Feature;

use App\Models\RepairGuide;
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

    public function test_admin_can_access_dashboard_and_crud_pages(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@fixlo.test')->firstOrFail();

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Ringkasan Data Fixlo');
        $this->actingAs($admin)->get('/admin/devices')->assertOk()->assertSee('iPhone 13');
        $this->actingAs($admin)->get('/admin/guides')->assertOk()->assertSee('Cara Mengganti Baterai iPhone 13');
        $this->actingAs($admin)->get('/admin/troubleshoot')->assertOk()->assertSee('Diagnosa Baterai');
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
            ->assertSee($guide->title);
    }
}
