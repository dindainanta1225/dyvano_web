<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Game;
use App\Models\GameImage;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@dynova.test'],
            [
                'name' => 'DYNOVA Admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ],
        );

        User::updateOrCreate(
            ['email' => 'user@dynova.test'],
            [
                'name' => 'DYNOVA User',
                'password' => Hash::make('user123'),
                'role' => 'user',
            ],
        );

        $categories = collect([
            ['name' => 'Adventure', 'description' => 'Game eksplorasi dan petualangan.'],
            ['name' => 'Action', 'description' => 'Game aksi dan tantangan cepat.'],
            ['name' => 'Puzzle', 'description' => 'Game teka-teki dan pemecahan masalah.'],
            ['name' => 'Simulation', 'description' => 'Game simulasi dan pembangunan.'],
        ]);

        $categoryModels = $categories->mapWithKeys(fn (array $category) => [
            $category['name'] => Category::updateOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']],
            ),
        ]);

        $games = [
            [
                'title' => 'Neon Echo',
                'slug' => 'neon-echo',
                'category' => 'Adventure',
                'description' => 'Game demo petualangan di kota futuristik DYNOVA. Jelajahi rute tersembunyi, pecahkan misteri, dan temukan gema cahaya.',
                'cover_image' => 'images/demo-placeholder.svg',
                'itch_url' => 'https://itch.io/',
                'status' => 'available',
                'release_date' => '2026-11-20',
            ],
            [
                'title' => 'Skybound Vanguard',
                'slug' => 'skybound-vanguard',
                'category' => 'Action',
                'description' => 'Game demo aksi udara yang sedang dalam pengembangan. Bersiaplah menghadapi armada musuh di langit neon.',
                'cover_image' => 'images/demo-placeholder.svg',
                'itch_url' => null,
                'status' => 'coming_soon',
                'release_date' => null,
            ],
        ];

        foreach ($games as $gameData) {
            $categoryName = $gameData['category'];
            unset($gameData['category']);

            $game = Game::updateOrCreate(
                ['slug' => $gameData['slug']],
                [
                    ...$gameData,
                    'category_id' => $categoryModels[$categoryName]->id,
                    'created_by' => $admin->id,
                ],
            );

            GameImage::updateOrCreate(
                ['game_id' => $game->id, 'image_path' => 'images/demo-placeholder.svg'],
                ['caption' => $game->title.' - screenshot demo'],
            );
        }
    }
}
