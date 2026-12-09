<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\RepairGuide;
use App\Models\User;
use App\Models\UserNotification;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FixloDropdownAlertNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_custom_dropdown_excludes_placeholder_from_options_and_replaces_native_select(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/service-centers');
        $response->assertOk()
            ->assertDontSee('<select', false)
            ->assertSee('fixloSelect(', false)
            ->assertSee('Semua merek')
            ->assertSee('Apple', false)
            ->assertSee('Samsung', false);

        $html = $response->getContent();
        $this->assertDoesNotMatchRegularExpression('/"label"\s*:\s*"Semua merek"/i', $html);

        $user = User::where('email', 'user@fixlo.test')->firstOrFail();
        $this->actingAs($user)
            ->get('/community/guides/create')
            ->assertOk()
            ->assertDontSee('[Laptop]', false)
            ->assertDontSee('[Handphone]', false)
            ->assertSee("opt.icon === 'laptop'", false)
            ->assertSee('ASUS VivoBook 14 (A1404ZA)', false)
            ->assertSee('Baterai cepat habis atau mati mendadak', false);

        $admin = User::where('email', 'admin@fixlo.test')->firstOrFail();
        $this->actingAs($admin)
            ->get('/admin/devices/create')
            ->assertOk()
            ->assertDontSee('<select', false)
            ->assertSee('Handphone', false)
            ->assertSee('Apple', false)
            ->assertSee('Samsung', false);

        $this->actingAs($admin)
            ->get('/admin/guides/create')
            ->assertOk()
            ->assertDontSee('<select', false)
            ->assertSee('iPhone 13', false)
            ->assertSee('Baterai cepat habis atau mati mendadak', false);
    }

    public function test_guest_does_not_see_notification_manager_but_receives_slide_in_toast_region(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('id="fixlo-toast-region"', false)
            ->assertDontSee('id="desktop-account-menu"', false)
            ->assertDontSee('id="fixlo-notification-manager"', false)
            ->assertDontSee('Buka pusat notifikasi', false);
    }

    public function test_registering_creates_welcome_notification_and_shows_notification_manager(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post('/register', [
            'auth_mode' => 'register',
            'name' => 'Teknisi Baru',
            'email' => 'teknisi.baru@fixlo.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect();

        $user = User::where('email', 'teknisi.baru@fixlo.test')->firstOrFail();

        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $user->id,
            'category' => 'welcome',
            'title' => 'Selamat Datang di Fixlo',
        ]);

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('id="desktop-account-menu"', false)
            ->assertSee('id="fixlo-notification-manager"', false)
            ->assertSee('Buka pusat notifikasi', false)
            ->assertSee('Selamat Datang di Fixlo');
    }

    public function test_moderation_notifications_and_manager_endpoints_enforce_ownership(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@fixlo.test')->firstOrFail();
        $author = User::where('email', 'user@fixlo.test')->firstOrFail();
        $otherUser = User::factory()->create();
        $device = Device::firstOrFail();

        $this->actingAs($author)->post('/community/guides', [
            'device_id' => $device->id,
            'title' => 'Panduan Pembersihan Port USB-C',
            'summary' => 'Membersihkan debu padat pada konektor pengisian daya dengan aman.',
            'difficulty' => 'easy',
            'risk_level' => 'low',
            'estimated_minutes' => 20,
        ])->assertRedirect();

        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $admin->id,
            'category' => 'moderation',
            'title' => 'Kiriman Panduan Komunitas Baru',
        ]);

        $guideId = RepairGuide::where('title', 'Panduan Pembersihan Port USB-C')->value('id');

        $this->actingAs($admin)
            ->post("/admin/guides/{$guideId}/approve")
            ->assertRedirect();

        $authorNotif = UserNotification::where('user_id', $author->id)
            ->where('title', 'Panduan Disetujui & Terbit')
            ->firstOrFail();

        // Pengguna lain tidak boleh membaca atau menghapus notifikasi milik author
        $this->actingAs($otherUser)
            ->postJson("/notifications/{$authorNotif->id}/read")
            ->assertForbidden();

        // Author dapat menandai dibaca & membersihkan semua notifikasinya
        $this->actingAs($author)
            ->postJson("/notifications/{$authorNotif->id}/read")
            ->assertOk();

        $this->assertNotNull($authorNotif->fresh()->read_at);

        $this->actingAs($author)
            ->deleteJson('/notifications')
            ->assertOk();

        $this->assertSame(0, UserNotification::where('user_id', $author->id)->count());
    }
}
