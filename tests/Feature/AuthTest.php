<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Game;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_auth_pages_and_public_pages(): void
    {
        $this->get('/')->assertOk();
        $this->get('/catalog')->assertOk();
        $this->get('/about')->assertOk();
        $this->get('/contact')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_guest_can_open_game_detail(): void
    {
        $category = Category::create([
            'name' => 'Adventure Test',
            'description' => 'Kategori pengujian.',
        ]);

        $creator = User::factory()->create(['role' => 'admin']);

        $game = Game::create([
            'category_id' => $category->id,
            'created_by' => $creator->id,
            'title' => 'Neon Echo Test',
            'slug' => 'neon-echo-test',
            'description' => 'Deskripsi game pengujian.',
            'cover_image' => 'images/demo-placeholder.svg',
            'itch_url' => null,
            'status' => 'coming_soon',
            'release_date' => null,
        ]);

        $this->get('/games/'.$game->slug)
            ->assertOk()
            ->assertSee('Neon Echo Test')
            ->assertSee('Coming Soon');
    }

    public function test_user_can_register_and_password_is_hashed(): void
    {
        $response = $this->post('/register', [
            'name' => 'Pengunjung DYNOVA',
            'email' => 'pengunjung@dynova.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'admin',
        ]);

        $user = User::where('email', 'pengunjung@dynova.test')->firstOrFail();

        $response->assertRedirect('/profile');
        $this->assertAuthenticatedAs($user);
        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('Password123!', $user->password));
    }

    public function test_register_validation_rejects_duplicate_email(): void
    {
        User::factory()->create([
            'email' => 'existing@dynova.test',
            'role' => 'user',
        ]);

        $this->post('/register', [
            'name' => 'Test User',
            'email' => 'existing@dynova.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertSessionHasErrors('email');
    }

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin-auth@dynova.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password123',
        ])->assertRedirect('/admin/dashboard');

        $this->assertAuthenticatedAs($admin);
    }

    public function test_user_login_redirects_to_profile(): void
    {
        $user = User::factory()->create([
            'email' => 'user-auth@dynova.test',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ])->assertRedirect('/profile');

        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_login_shows_error(): void
    {
        $this->post('/login', [
            'email' => 'unknown@dynova.test',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');
    }

    public function test_profile_requires_authentication(): void
    {
        $this->get('/profile')->assertRedirect('/login');
    }

    public function test_regular_user_cannot_open_admin_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertForbidden();
    }

    public function test_admin_can_open_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk();
    }

    public function test_logged_in_user_can_logout(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect('/');

        $this->assertGuest();
    }
}
