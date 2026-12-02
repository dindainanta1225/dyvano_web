<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Game;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPageTest extends TestCase
{
    use RefreshDatabase;

    private function createGame(string $status = 'available'): Game
    {
        $category = Category::create([
            'name' => 'Adventure '.$status,
            'description' => 'Kategori pengujian.',
        ]);

        $creator = User::factory()->create(['role' => 'admin']);

        return Game::create([
            'category_id' => $category->id,
            'created_by' => $creator->id,
            'title' => 'Neon Echo '.$status,
            'slug' => 'neon-echo-'.$status,
            'description' => 'Deskripsi game pengujian.',
            'cover_image' => 'images/demo-placeholder.svg',
            'itch_url' => $status === 'available' ? 'https://itch.io/' : null,
            'status' => $status,
            'release_date' => $status === 'available' ? '2026-11-20' : null,
        ]);
    }

    public function test_home_and_public_pages_are_accessible_to_guests(): void
    {
        $this->createGame();

        $this->get('/')->assertOk()->assertSee('DYNOVA')->assertSee('Latest Games');
        $this->get('/catalog')->assertOk()->assertSee('Neon Echo available');
        $this->get('/about')->assertOk()->assertSee('ABOUT DYNOVA');
        $this->get('/contact')->assertOk()->assertSee('CONTACT');
    }

    public function test_home_displays_database_game_and_empty_state(): void
    {
        $this->get('/')->assertOk()->assertSee('Belum ada game');

        $game = $this->createGame();

        $this->get('/')
            ->assertOk()
            ->assertSee($game->title)
            ->assertSee($game->category->name);
    }

    public function test_public_detail_route_works_with_database_game(): void
    {
        $game = $this->createGame();
        $game->images()->create([
            'image_path' => 'images/demo-placeholder.svg',
            'caption' => 'Demo gallery screenshot',
        ]);

        $this->get('/games/'.$game->slug)
            ->assertOk()
            ->assertSee($game->title)
            ->assertSee('Buka itch.io')
            ->assertSee('Screenshot Game')
            ->assertSee('Demo gallery screenshot');
    }

    public function test_navigation_shows_login_and_register_to_guest(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(route('login'))
            ->assertSee(route('register'));
    }

    public function test_navigation_shows_profile_and_logout_to_authenticated_user(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee(route('profile'))
            ->assertSee(route('logout'));
    }
}
