<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Game;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function category(string $name = 'Adventure'): Category
    {
        return Category::create([
            'name' => $name,
            'description' => 'Kategori untuk pengujian.',
        ]);
    }

    private function game(Category $category, User $creator, array $overrides = []): Game
    {
        return Game::create([
            'category_id' => $category->id,
            'created_by' => $creator->id,
            'title' => 'Neon Trail',
            'slug' => 'neon-trail',
            'description' => 'Deskripsi game pengujian.',
            'cover_image' => 'images/demo-placeholder.svg',
            'itch_url' => null,
            'status' => 'coming_soon',
            'release_date' => null,
            ...$overrides,
        ]);
    }

    private function png(string $name): UploadedFile
    {
        $content = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC',
            true,
        );

        return UploadedFile::fake()->createWithContent($name, (string) $content);
    }

    public function test_admin_routes_redirect_guest_and_forbid_regular_users(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.games.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.categories.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.reports.index'))->assertForbidden();
    }

    public function test_admin_dashboard_and_reports_use_database_statistics(): void
    {
        $admin = $this->admin();
        $adventure = $this->category('Adventure');
        $puzzle = $this->category('Puzzle');
        $this->game($adventure, $admin, ['status' => 'available']);
        $this->game($puzzle, $admin, [
            'title' => 'Future Puzzle',
            'slug' => 'future-puzzle',
            'status' => 'coming_soon',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Total Game')
            ->assertSee('2');

        $this->actingAs($admin)
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee('Adventure')
            ->assertSee('Puzzle')
            ->assertSee('Available')
            ->assertSee('Coming Soon');
    }

    public function test_admin_can_create_game_with_cover_and_multiple_screenshots(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        $category = $this->category();

        $response = $this->actingAs($admin)->post(route('admin.games.store'), [
            'title' => 'Starline Protocol',
            'category_id' => $category->id,
            'description' => 'A demo game created by the test.',
            'cover_image' => $this->png('cover.png'),
            'screenshots' => [$this->png('screen-one.png'), $this->png('screen-two.png')],
            'release_date' => '2026-12-01',
            'itch_url' => 'https://dynova.itch.io/starline-protocol',
            'status' => 'available',
        ]);

        $game = Game::where('slug', 'starline-protocol')->firstOrFail();

        $response->assertRedirect(route('admin.games.edit', $game));
        $this->assertDatabaseHas('games', [
            'id' => $game->id,
            'created_by' => $admin->id,
            'status' => 'available',
            'itch_url' => 'https://dynova.itch.io/starline-protocol',
        ]);
        $this->assertSame(2, $game->images()->count());
        Storage::disk('public')->assertExists($game->cover_image);
        foreach ($game->images as $image) {
            Storage::disk('public')->assertExists($image->image_path);
        }
    }

    public function test_game_upload_rejects_external_links_and_does_not_create_record(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        $category = $this->category();

        $this->actingAs($admin)
            ->from(route('admin.games.create'))
            ->post(route('admin.games.store'), [
                'title' => 'Untrusted Link',
                'category_id' => $category->id,
                'description' => 'Test description.',
                'cover_image' => $this->png('cover.png'),
                'itch_url' => 'https://example.com/game',
                'status' => 'available',
            ])
            ->assertRedirect(route('admin.games.create'))
            ->assertSessionHasErrors('itch_url');

        $this->assertDatabaseMissing('games', ['title' => 'Untrusted Link']);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_game_creation_accepts_itch_io_host_without_case_sensitivity(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        $category = $this->category();

        $response = $this->actingAs($admin)->post(route('admin.games.store'), [
            'title' => 'Case-Sensitive Host',
            'category_id' => $category->id,
            'description' => 'Test description.',
            'cover_image' => $this->png('cover.png'),
            'itch_url' => 'https://DYNOVA.ITCH.IO/game',
            'status' => 'available',
        ]);

        $game = Game::where('slug', 'case-sensitive-host')->firstOrFail();

        $response->assertRedirect(route('admin.games.edit', $game));
        $this->assertDatabaseHas('games', [
            'id' => $game->id,
            'itch_url' => 'https://DYNOVA.ITCH.IO/game',
        ]);
    }

    public function test_admin_cannot_remove_another_games_screenshot(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        $category = $this->category();
        $firstGame = $this->game($category, $admin);
        $otherGame = $this->game($category, $admin, [
            'title' => 'Other Trail',
            'slug' => 'other-trail',
        ]);
        $otherScreenshot = $otherGame->images()->create([
            'image_path' => 'games/screenshots/other-screen.png',
        ]);
        Storage::disk('public')->put($otherScreenshot->image_path, 'screen');

        $this->actingAs($admin)
            ->from(route('admin.games.edit', $firstGame))
            ->put(route('admin.games.update', $firstGame), [
                'title' => $firstGame->title,
                'category_id' => $category->id,
                'description' => $firstGame->description,
                'release_date' => null,
                'itch_url' => null,
                'status' => 'coming_soon',
                'images_to_remove' => [$otherScreenshot->id],
            ])
            ->assertRedirect(route('admin.games.edit', $firstGame))
            ->assertSessionHasErrors('images_to_remove');

        $this->assertModelExists($otherScreenshot);
        Storage::disk('public')->assertExists($otherScreenshot->image_path);
    }

    public function test_admin_game_creation_validates_image_content(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        $category = $this->category();

        $this->actingAs($admin)
            ->from(route('admin.games.create'))
            ->post(route('admin.games.store'), [
                'title' => 'Not an Image',
                'category_id' => $category->id,
                'description' => 'Test description.',
                'cover_image' => UploadedFile::fake()->createWithContent('cover.txt', 'not an image'),
                'status' => 'coming_soon',
            ])
            ->assertRedirect(route('admin.games.create'))
            ->assertSessionHasErrors('cover_image');

        $this->assertDatabaseMissing('games', ['title' => 'Not an Image']);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_admin_can_update_game_replace_cover_and_remove_screenshot(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        $category = $this->category();
        Storage::disk('public')->put('games/covers/old-cover.png', 'old-cover');
        Storage::disk('public')->put('games/screenshots/old-screen.png', 'old-screen');
        $game = $this->game($category, $admin, ['cover_image' => 'games/covers/old-cover.png']);
        $oldScreenshot = $game->images()->create(['image_path' => 'games/screenshots/old-screen.png']);

        $response = $this->actingAs($admin)->put(route('admin.games.update', $game), [
            'title' => 'Neon Trail Updated',
            'category_id' => $category->id,
            'description' => 'Updated test description.',
            'cover_image' => $this->png('new-cover.png'),
            'screenshots' => [$this->png('new-screen.png')],
            'images_to_remove' => [$oldScreenshot->id],
            'release_date' => '2027-01-15',
            'itch_url' => null,
            'status' => 'coming_soon',
        ]);

        $game->refresh();
        $response->assertRedirect(route('admin.games.edit', $game));
        $this->assertSame('neon-trail-updated', $game->slug);
        $this->assertDatabaseHas('games', ['id' => $game->id, 'title' => 'Neon Trail Updated']);
        $this->assertDatabaseMissing('game_images', ['id' => $oldScreenshot->id]);
        $this->assertSame(1, $game->images()->count());
        Storage::disk('public')->assertMissing('games/covers/old-cover.png');
        Storage::disk('public')->assertMissing('games/screenshots/old-screen.png');
        Storage::disk('public')->assertExists($game->cover_image);
        Storage::disk('public')->assertExists($game->images()->firstOrFail()->image_path);
    }

    public function test_admin_can_update_game_without_uploading_screenshots(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        $category = $this->category();
        $game = $this->game($category, $admin);

        $this->actingAs($admin)
            ->put(route('admin.games.update', $game), [
                'title' => 'Neon Trail Updated',
                'category_id' => $category->id,
                'description' => 'Updated test description.',
                'status' => 'coming_soon',
            ])
            ->assertRedirect(route('admin.games.edit', $game));

        $game->refresh();
        $this->assertSame('Neon Trail Updated', $game->title);
        $this->assertSame(0, $game->images()->count());
    }

    public function test_admin_can_delete_game_and_unreferenced_images(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        $category = $this->category();
        Storage::disk('public')->put('games/covers/delete-cover.png', 'cover');
        Storage::disk('public')->put('games/screenshots/delete-screen.png', 'screen');
        $game = $this->game($category, $admin, ['cover_image' => 'games/covers/delete-cover.png']);
        $game->images()->create(['image_path' => 'games/screenshots/delete-screen.png']);

        $this->actingAs($admin)
            ->delete(route('admin.games.destroy', $game))
            ->assertRedirect(route('admin.games.index'));

        $this->assertDatabaseMissing('games', ['id' => $game->id]);
        $this->assertDatabaseMissing('game_images', ['game_id' => $game->id]);
        Storage::disk('public')->assertMissing('games/covers/delete-cover.png');
        Storage::disk('public')->assertMissing('games/screenshots/delete-screen.png');
    }

    public function test_admin_can_create_update_and_delete_category(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Roguelike',
            'description' => 'Procedural action games.',
        ])->assertRedirect(route('admin.categories.index'));

        $category = Category::where('name', 'Roguelike')->firstOrFail();

        $this->put(route('admin.categories.update', $category), [
            'name' => 'Roguelite',
            'description' => 'Updated category.',
        ])->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Roguelite']);

        $this->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_category_validation_rejects_duplicate_name_and_used_category_cannot_be_deleted(): void
    {
        $admin = $this->admin();
        $category = $this->category();
        $this->game($category, $admin);
        $this->category('Puzzle');

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Adventure',
                'description' => null,
            ])
            ->assertSessionHasErrors('name');

        $this->delete(route('admin.categories.destroy', $category))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertModelExists($category);
    }

    public function test_admin_game_search_filters_and_pagination_are_available(): void
    {
        $admin = $this->admin();
        $category = $this->category();
        for ($number = 1; $number <= 17; $number++) {
            $this->game($category, $admin, [
                'title' => 'Admin Game '.sprintf('%02d', $number),
                'slug' => 'admin-game-'.$number,
                'status' => $number === 1 ? 'coming_soon' : 'available',
            ]);
        }

        $this->actingAs($admin)
            ->get(route('admin.games.index', ['q' => 'Admin Game', 'category' => $category->id, 'status' => 'available']))
            ->assertOk()
            ->assertSee('Admin Game 17')
            ->assertDontSee('Admin Game 01')
            ->assertSee('page=2');
    }

    public function test_admin_game_list_escapes_titles_and_uses_static_delete_confirmation(): void
    {
        $admin = $this->admin();
        $category = $this->category();
        $title = "<script>alert('x')</script>";
        $game = $this->game($category, $admin, [
            'title' => $title,
            'slug' => 'script-title',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.games.index'));

        $response->assertOk()
            ->assertSee('&lt;script&gt;alert(', false)
            ->assertSee("onsubmit=\"return confirm('Hapus game ini? File gambar yang tidak digunakan juga akan dihapus.');\"", false)
            ->assertDontSee($title, false);
        $this->assertModelExists($game);
    }
}
