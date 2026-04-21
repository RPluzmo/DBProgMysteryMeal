<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomRecipe;
use App\Models\GameScore;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'users' => User::query()->count(),
                'admins' => User::query()->where('role', User::ROLE_ADMIN)->count(),
                'recipes' => CustomRecipe::query()->count(),
                'scores' => GameScore::query()->count(),
            ],
            'recentUsers' => User::query()->latest()->take(5)->get(),
            'recentRecipes' => CustomRecipe::query()->latest()->take(5)->get(),
            'recentScores' => GameScore::query()->with('user:id,name')->latest()->take(5)->get(),
        ]);
    }
}
