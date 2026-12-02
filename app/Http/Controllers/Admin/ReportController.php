<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Game;
use Illuminate\Contracts\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $totalGames = Game::count();

        return view('admin.reports.index', [
            'totalGames' => $totalGames,

            'availableGames' => Game::where('status', 'available')->count(),

            'comingSoonGames' => Game::where('status', 'coming_soon')->count(),

            'categoryReports' => Category::query()
                ->withCount('games')
                ->withCount([
                    'games as available_games_count' => fn ($query) => $query->where('status', 'available'),
                    'games as coming_soon_games_count' => fn ($query) => $query->where('status', 'coming_soon'),
                ])
                ->orderBy('name')
                ->get(),

            'totalCategories' => Category::count(),

            'upcomingGame' => Game::with('category')
                ->where('status', 'coming_soon')
                ->latest()
                ->first(),
        ]);
    }
}
