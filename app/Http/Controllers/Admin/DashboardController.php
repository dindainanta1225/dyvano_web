<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Game;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'totalGames' => Game::count(),
            'totalCategories' => Category::count(),
            'availableGames' => Game::where('status', 'available')->count(),
            'comingSoonGames' => Game::where('status', 'coming_soon')->count(),
            'latestGames' => Game::with('category')->latest()->orderByDesc('id')->limit(8)->get(),
        ]);
    }
}
