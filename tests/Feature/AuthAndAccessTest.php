<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndAccessTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::factory()->create([
            'name' => 'Test User',
            'email' => 'admin@library.test',
            'password' => Hash::make('password'),
            'role' => $role,
        ]);
    }

    public function test_guest_cannot_access_protected_pages(): void
    {
        $this->get('/books')->assertRedirect('/login');
        $this->get('/loans/report')->assertRedirect('/login');
    }

    public function test_login_page_renders(): void
    {
        $this->get('/login')->assertOk()->assertSee('Library Login');
    }

    public function test_wrong_credentials_show_an_error(): void
    {
        $this->user('admin');

        $this->post('/login', [
            'email' => 'admin@library.test',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');
    }

    public function test_admin_can_log_in_and_reaches_dashboard(): void
    {
        $this->user('admin');

        $response = $this->post('/login', [
            'email' => 'admin@library.test',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
    }

    public function test_officer_can_use_daily_crud_but_not_admin_pages(): void
    {
        $officer = $this->user('officer');

        $this->actingAs($officer)->get('/books')->assertOk();
        $this->actingAs($officer)->get('/members')->assertOk();
        $this->actingAs($officer)->get('/loans')->assertOk();
        $this->actingAs($officer)->get('/categories')->assertForbidden();
        $this->actingAs($officer)->get('/users')->assertForbidden();
    }

    public function test_admin_can_open_admin_pages(): void
    {
        $admin = $this->user('admin');

        $this->actingAs($admin)->get('/categories')->assertOk();
        $this->actingAs($admin)->get('/users')->assertOk();
    }

    public function test_logout_ends_the_session(): void
    {
        $this->actingAs($this->user('officer'))
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
    }
}
