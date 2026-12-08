<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_route_opens_authentication_drawer_in_register_mode(): void
    {
        $response = $this->get('/register');

        $response->assertRedirect('/');
        $response->assertSessionHas('auth_drawer', 'register');

        $homeResponse = $this->followingRedirects()->get('/register');
        $homeResponse->assertOk()
            ->assertSee('id="auth-drawer"', false)
            ->assertSee('authDrawerOpen: true', false)
            ->assertSee("authMode: 'register'", false)
            ->assertSee('Buat akun Fixlo');
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_new_users_stay_on_current_page_when_registering_from_drawer(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'drawer@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'auth_mode' => 'register',
            'redirect_to' => '/guides',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/guides');
    }
}
