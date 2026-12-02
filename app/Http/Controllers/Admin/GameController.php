<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Game;
use App\Models\GameImage;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class GameController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'status' => ['nullable', 'in:available,coming_soon'],
        ]);

        $games = Game::query()
            ->with('category')
            ->when(
                filled($filters['q'] ?? null),
                fn (Builder $query) => $query->where('title', 'like', '%'.$filters['q'].'%'),
            )
            ->when(
                filled($filters['category'] ?? null),
                fn (Builder $query) => $query->where('category_id', $filters['category']),
            )
            ->when(
                filled($filters['status'] ?? null),
                fn (Builder $query) => $query->where('status', $filters['status']),
            )
            ->latest()
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.games.index', [
            'games' => $games,
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('admin.games.create', [
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateGame($request, true);
        $storedPaths = [];

        try {
            $coverPath = $this->storeImage($request->file('cover_image'), 'games/covers', $storedPaths);

            $game = DB::transaction(function () use ($validated, $coverPath, $request, &$storedPaths): Game {
                $game = Game::create([
                    'category_id' => $validated['category_id'],
                    'created_by' => $request->user()->id,
                    'title' => $validated['title'],
                    'slug' => $this->uniqueSlug($validated['title']),
                    'description' => $validated['description'],
                    'cover_image' => $coverPath,
                    'itch_url' => $validated['itch_url'] ?? null,
                    'status' => $validated['status'],
                    'release_date' => $validated['release_date'] ?? null,
                ]);

                $this->storeScreenshots($game, $request->file('screenshots', []), $storedPaths);

                return $game;
            });
        } catch (Throwable $exception) {
            $this->deleteStoredPaths($storedPaths);
            throw $exception;
        }

        return redirect()->route('admin.games.edit', $game)->with('success', 'Game berhasil ditambahkan.');
    }

    public function edit(Game $game): View
    {
        $game->load('images');

        return view('admin.games.edit', [
            'game' => $game,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Game $game): RedirectResponse
    {
        $validated = $this->validateGame($request, false);
        $storedPaths = [];
        $removedPaths = [];

        $imageIdsToRemove = $validated['images_to_remove'] ?? [];
        unset($validated['images_to_remove'], $validated['screenshots'], $validated['cover_image']);

        $imagesToRemove = $game->images()->whereIn('id', $imageIdsToRemove)->get();

        if ($imagesToRemove->count() !== count(array_unique($imageIdsToRemove))) {
            throw ValidationException::withMessages([
                'images_to_remove' => 'Salah satu screenshot yang dipilih tidak ditemukan pada game ini.',
            ]);
        }

        try {
            $newCoverPath = $request->hasFile('cover_image')
                ? $this->storeImage($request->file('cover_image'), 'games/covers', $storedPaths)
                : null;

            $newScreenshots = $request->file('screenshots', []) ?? [];
            $updatedGame = DB::transaction(function () use (
                $game,
                $validated,
                $newCoverPath,
                $newScreenshots,
                $imagesToRemove,
                &$storedPaths,
                &$removedPaths,
            ): Game {
                $oldCoverPath = $game->cover_image;
                $updatedGameData = [
                    ...$validated,
                    'slug' => $game->title !== $validated['title']
                        ? $this->uniqueSlug($validated['title'], $game)
                        : $game->slug,
                ];

                if ($newCoverPath !== null) {
                    $updatedGameData['cover_image'] = $newCoverPath;
                }

                $game->update($updatedGameData);

                if ($newCoverPath !== null) {
                    $removedPaths[] = $oldCoverPath;
                }

                foreach ($imagesToRemove as $image) {
                    $removedPaths[] = $image->image_path;
                    $image->delete();
                }

                $this->storeScreenshots($game, $newScreenshots, $storedPaths);

                return $game;
            });
        } catch (Throwable $exception) {
            $this->deleteStoredPaths($storedPaths);
            throw $exception;
        }

        $this->deleteUnreferencedPaths($removedPaths);

        return redirect()->route('admin.games.edit', $updatedGame)->with('success', 'Game berhasil diperbarui.');
    }

    public function destroy(Game $game): RedirectResponse
    {
        $paths = [$game->cover_image, ...$game->images()->pluck('image_path')->all()];

        DB::transaction(fn () => $game->delete());
        $this->deleteUnreferencedPaths($paths);

        return redirect()->route('admin.games.index')->with('success', 'Game berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateGame(Request $request, bool $isCreating): array
    {
        $itchUrlRule = function (string $attribute, mixed $value, \Closure $fail): void {
            if ($value === null || $value === '') {
                return;
            }

            $host = parse_url($value, PHP_URL_HOST);
            $host = is_string($host) ? strtolower($host) : null;

            if ($host === null || ($host !== 'itch.io' && ! str_ends_with($host, '.itch.io'))) {
                $fail('URL harus mengarah ke itch.io.');
            }
        };

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'description' => ['required', 'string', 'max:20000'],
            'cover_image' => [$isCreating ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'screenshots' => ['nullable', 'array', 'max:10'],
            'screenshots.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'release_date' => ['nullable', 'date'],
            'itch_url' => ['nullable', 'url:http,https', 'max:2048', $itchUrlRule],
            'status' => ['required', 'in:available,coming_soon'],
            'images_to_remove' => ['sometimes', 'array', 'max:20'],
            'images_to_remove.*' => ['required', 'integer', 'distinct'],
        ], [
            'cover_image.required' => 'Cover game wajib diunggah.',
            'cover_image.image' => 'File cover harus berupa gambar.',
            'cover_image.mimes' => 'Cover harus berformat JPG, PNG, atau WebP.',
            'cover_image.max' => 'Ukuran cover maksimal 5 MB.',
            'screenshots.max' => 'Maksimal 10 screenshot dapat ditambahkan sekaligus.',
            'screenshots.*.image' => 'Setiap screenshot harus berupa gambar.',
            'screenshots.*.mimes' => 'Screenshot harus berformat JPG, PNG, atau WebP.',
            'screenshots.*.max' => 'Ukuran setiap screenshot maksimal 5 MB.',
            'category_id.exists' => 'Kategori yang dipilih tidak tersedia.',
            'status.in' => 'Status game tidak valid.',
        ]);

        if (isset($validated['itch_url']) && $validated['status'] !== 'available') {
            throw ValidationException::withMessages([
                'itch_url' => 'Link itch.io hanya dapat diisi untuk game berstatus Available.',
            ]);
        }

        return $validated;
    }

    /**
     * @param  array<int, string>  $storedPaths
     */
    private function storeImage(UploadedFile $file, string $directory, array &$storedPaths): string
    {
        $path = $file->store($directory, 'public');

        if (! is_string($path) || $path === '') {
            throw new RuntimeException('Gagal menyimpan file gambar. Silakan coba kembali.');
        }

        $storedPaths[] = $path;

        return $path;
    }

    /**
     * @param  array<int, UploadedFile>  $screenshots
     * @param  array<int, string>  $storedPaths
     */
    private function storeScreenshots(Game $game, array $screenshots, array &$storedPaths): void
    {
        foreach ($screenshots as $screenshot) {
            $path = $this->storeImage($screenshot, 'games/screenshots', $storedPaths);
            $game->images()->create(['image_path' => $path]);
        }
    }

    private function uniqueSlug(string $title, ?Game $currentGame = null): string
    {
        $baseSlug = Str::slug($title) ?: 'game';
        $slug = $baseSlug;
        $suffix = 2;

        while (Game::query()
            ->where('slug', $slug)
            ->when($currentGame, fn (Builder $query) => $query->where('id', '!=', $currentGame->getKey()))
            ->exists()) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    /**
     * @param  array<int, string>  $paths
     */
    private function deleteStoredPaths(array $paths): void
    {
        foreach (array_unique($paths) as $path) {
            if (Storage::disk('public')->exists($path) && ! Storage::disk('public')->delete($path)) {
                throw new RuntimeException('Perubahan dibatalkan, tetapi file sementara gagal dibersihkan: '.$path);
            }
        }
    }

    /**
     * @param  array<int, string|null>  $paths
     */
    private function deleteUnreferencedPaths(array $paths): void
    {
        foreach (array_unique(array_filter($paths)) as $path) {
            if (! str_starts_with($path, 'games/covers/') && ! str_starts_with($path, 'games/screenshots/')) {
                continue;
            }

            $isReferenced = Game::where('cover_image', $path)->exists()
                || GameImage::where('image_path', $path)->exists();

            if (! $isReferenced && Storage::disk('public')->exists($path) && ! Storage::disk('public')->delete($path)) {
                throw new RuntimeException('Data sudah diperbarui, tetapi file lama gagal dibersihkan: '.$path);
            }
        }
    }
}
