<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_route_opens_authentication_drawer_without_standalone_page(): void
    {
        $response = $this->get('/login');

        $response->assertRedirect('/');
        $response->assertSessionHas('auth_drawer', 'login');

        $homeResponse = $this->followingRedirects()->get('/login');
        $homeResponse->assertOk()
            ->assertSee('id="auth-drawer"', false)
            ->assertSee('authDrawerOpen: true', false)
            ->assertSee('Selamat datang kembali');
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_stay_on_current_page_when_authenticating_from_drawer(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'auth_mode' => 'login',
            'redirect_to' => '/troubleshoot',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/troubleshoot');
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->from('/troubleshoot')->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
            'auth_mode' => 'login',
        ])->assertRedirect('/troubleshoot');

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
