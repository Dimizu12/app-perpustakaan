<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileThemeTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_change_the_theme(): void
    {
        $this->put('/profile/theme', ['theme' => 'dark'])->assertRedirect('/login');
    }

    public function test_user_can_switch_to_dark_and_back(): void
    {
        $user = User::factory()->create(['role' => 'officer', 'theme' => 'light']);

        $this->actingAs($user)
            ->put('/profile/theme', ['theme' => 'dark'])
            ->assertRedirect();

        $this->assertSame('dark', $user->fresh()->theme);

        $this->actingAs($user->fresh())
            ->get('/profile')
            ->assertOk()
            ->assertSee('class="dark"', false)
            ->assertSee('Dark mode');

        $this->actingAs($user->fresh())
            ->put('/profile/theme', ['theme' => 'light'])
            ->assertRedirect();

        $this->assertSame('light', $user->fresh()->theme);
    }

    public function test_invalid_theme_is_rejected(): void
    {
        $user = User::factory()->create(['role' => 'officer']);

        $this->actingAs($user)
            ->put('/profile/theme', ['theme' => 'neon'])
            ->assertSessionHasErrors('theme');

        $this->assertSame('light', $user->fresh()->theme);
    }
}
