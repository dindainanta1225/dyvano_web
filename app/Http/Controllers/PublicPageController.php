<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Game;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PublicPageController extends Controller
{
    public function home(): View
    {
        $latestGames = Game::with('category')
            ->latest()
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        $featuredGames = Game::with('category')
            ->where('status', 'available')
            ->latest()
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('welcome', compact('latestGames', 'featuredGames'));
    }

    public function catalog(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'status' => ['nullable', 'in:available,coming_soon'],
        ], [
            'q.string' => 'Pencarian harus berupa teks.',
            'q.max' => 'Pencarian maksimal 100 karakter.',
            'category.integer' => 'Kategori tidak valid.',
            'category.exists' => 'Kategori yang dipilih tidak tersedia.',
            'status.in' => 'Status game tidak valid.',
        ]);

        $gamesQuery = Game::query()
            ->with('category')
            ->when(
                filled($filters['q'] ?? null),
                fn ($query) => $query->where('title', 'like', '%'.$filters['q'].'%'),
            )
            ->when(
                filled($filters['category'] ?? null),
                fn ($query) => $query->where('category_id', $filters['category']),
            )
            ->when(
                filled($filters['status'] ?? null),
                fn ($query) => $query->where('status', $filters['status']),
            )
            ->latest()
            ->orderByDesc('id');

        $games = $gamesQuery->paginate(9)->appends($filters);
        $categories = Category::query()->orderBy('name')->get(['id', 'name']);

        return view('catalog', compact('games', 'categories', 'filters'));
    }

    public function show(string $slug): View
    {
        $game = Game::with(['category', 'images'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('game-detail', compact('game'));
    }

    public function about(): View
    {
        return view('about');
    }

    public function contact(): View
    {
        return view('contact');
    }
}
