<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Game;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    private function createCategory(string $name): Category
    {
        return Category::create([
            'name' => $name,
            'description' => 'Kategori untuk pengujian.',
        ]);
    }

    private function createGame(
        string $title,
        Category $category,
        string $status = 'available',
        ?string $releaseDate = '2026-11-20',
    ): Game {
        return Game::create([
            'category_id' => $category->id,
            'created_by' => User::factory()->create(['role' => 'admin'])->id,
            'title' => $title,
            'slug' => str($title)->slug()->toString(),
            'description' => 'Deskripsi '.$title,
            'cover_image' => 'images/demo-placeholder.svg',
            'itch_url' => $status === 'available' ? 'https://itch.io/' : null,
            'status' => $status,
            'release_date' => $releaseDate,
        ]);
    }

    public function test_catalog_shows_database_games_and_release_date(): void
    {
        $category = $this->createCategory('Adventure');
        $game = $this->createGame('Neon Frontier', $category);

        $this->get('/catalog')
            ->assertOk()
            ->assertSee($game->title)
            ->assertSee($category->name)
            ->assertSee('Available')
            ->assertSee('20 Nov 2026')
            ->assertSee(route('games.show', $game->slug));
    }

    public function test_search_filters_game_titles(): void
    {
        $category = $this->createCategory('Action');
        $this->createGame('Neon Frontier', $category);
        $this->createGame('Quiet Harbor', $category);

        $this->get('/catalog?q=Neon')
            ->assertOk()
            ->assertSee('Neon Frontier')
            ->assertDontSee('Quiet Harbor');
    }

    public function test_category_filter_returns_games_in_selected_category(): void
    {
        $adventure = $this->createCategory('Adventure');
        $puzzle = $this->createCategory('Puzzle');
        $this->createGame('Lost Temple', $adventure);
        $this->createGame('Crystal Grid', $puzzle);

        $this->get('/catalog?category='.$adventure->id)
            ->assertOk()
            ->assertSee('Lost Temple')
            ->assertDontSee('Crystal Grid');
    }

    public function test_status_filter_returns_only_matching_games(): void
    {
        $category = $this->createCategory('Simulation');
        $this->createGame('Open Skies', $category, 'available');
        $this->createGame('Future Skies', $category, 'coming_soon', null);

        $this->get('/catalog?status=coming_soon')
            ->assertOk()
            ->assertSee('Future Skies')
            ->assertDontSee('Open Skies');
    }

    public function test_search_category_and_status_filters_can_be_combined(): void
    {
        $adventure = $this->createCategory('Adventure');
        $puzzle = $this->createCategory('Puzzle');
        $this->createGame('Neon Quest', $adventure, 'available');
        $this->createGame('Neon Riddle', $puzzle, 'available');
        $this->createGame('Neon Future', $adventure, 'coming_soon', null);

        $this->get('/catalog?q=Neon&category='.$adventure->id.'&status=available')
            ->assertOk()
            ->assertSee('Neon Quest')
            ->assertDontSee('Neon Riddle')
            ->assertDontSee('Neon Future');
    }

    public function test_catalog_paginates_and_preserves_filters(): void
    {
        $category = $this->createCategory('Arcade');
        for ($number = 1; $number <= 10; $number++) {
            $this->createGame(sprintf('Arcade %02d', $number), $category);
        }

        $response = $this->get('/catalog?q=Arcade&category='.$category->id.'&status=available')
            ->assertOk()
            ->assertSee('Arcade 10')
            ->assertDontSee('Arcade 01')
            ->assertSee('page=2')
            ->assertSee('category='.$category->id);

        $this->get('/catalog?page=2&q=Arcade&category='.$category->id.'&status=available')
            ->assertOk()
            ->assertSee('Arcade 01')
            ->assertDontSee('Arcade 10');
    }

    public function test_invalid_catalog_filters_are_rejected(): void
    {
        $this->get('/catalog?category=99999&status=unknown')
            ->assertRedirect()
            ->assertSessionHasErrors(['category', 'status']);
    }

    public function test_empty_search_results_show_informative_state(): void
    {
        $this->get('/catalog?q=NothingMatches')
            ->assertOk()
            ->assertSee('Tidak ada game yang cocok')
            ->assertSee('Hapus semua filter');
    }

    public function test_catalog_is_public(): void
    {
        $this->get('/catalog')->assertOk();
    }
}
