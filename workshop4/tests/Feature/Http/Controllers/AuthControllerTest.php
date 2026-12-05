<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_page_renders_for_guests(): void
    {
        $response = $this->get('/register');

        $response->assertOk();
        $response->assertSee('Sign up');
    }

    public function test_authenticated_users_are_redirected_to_courses_from_guest_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/register')->assertRedirect('/courses');
        $this->get('/login')->assertRedirect('/courses');
        $this->get('/')->assertRedirect('/courses');
    }

    public function test_registration_creates_an_authenticated_user(): void
    {
        $response = $this->post('/register', [
            'name' => 'New User',
            'email' => 'new-user@example.test',
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
        ]);

        $response->assertRedirect('/courses');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'New User',
            'email' => 'new-user@example.test',
            'role' => 'user',
        ]);

        $this->get('/courses')->assertOk();
    }

    public function test_valid_credentials_open_protected_pages(): void
    {
        config(['session.driver' => 'database']);

        $user = User::factory()->create([
            'email' => 'returning-user@example.test',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/courses');
        $this->assertAuthenticatedAs($user);
        $this->get('/courses')->assertOk();
    }

    public function test_authenticated_user_can_log_out(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }
}
