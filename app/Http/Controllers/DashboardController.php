<?php

namespace App\Http\Controllers;

use App\Models\CustomRecipe;
use App\Models\FavoriteRecipe;
use App\Models\GameScore;
use App\Models\User;
use App\Services\RecipeSearchService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request, RecipeSearchService $recipeSearchService)
    {
        $sessionId = $request->session()->getId();
        $user = $request->user();

        $favorites = FavoriteRecipe::query()
            ->when(
                $user,
                fn ($query) => $query->where('user_id', $user->id),
                fn ($query) => $query->where('session_id', $sessionId)
            )
            ->latest()
            ->get()
            ->map(function (FavoriteRecipe $favorite) {
                return array_merge($favorite->payload ?? [], [
                    'is_favorite' => true,
                ]);
            })
            ->values()
            ->all();

        $customRecipes = CustomRecipe::query()
            ->with('user:id,name')
            ->latest()
            ->get()
            ->map(function (CustomRecipe $recipe) use ($user) {
                $canEdit = (bool) ($user && ($user->isAdmin() || (int) $recipe->user_id === (int) $user->id));

                return [
                    'key' => 'custom-' . $recipe->id,
                    'source' => 'custom',
                    'title' => $recipe->title,
                    'image' => $this->toPublicImageUrl($recipe->image_url),
                    'cook_time' => $recipe->cook_minutes,
                    'servings' => null,
                    'match_percent' => 0,
                    'available_ingredients' => [],
                    'missing_ingredients' => [],
                    'summary' => $recipe->description,
                    'instructions' => $recipe->steps ?? [],
                    'tips' => $recipe->tips ?? [],
                    'source_url' => null,
                    'serving_hint' => null,
                    'is_ai_generated' => false,
                    'author' => $recipe->user?->name ?? 'Seed',
                    'can_edit' => $canEdit,
                    'edit_url' => $canEdit ? route('custom-recipes.edit', $recipe) : null,
                ];
            })
            ->values()
            ->all();

        return view('pages.dashboard.index', [
            'appData' => [
                'favorites' => $favorites,
                'customRecipes' => $customRecipes,
                'scores' => [
                    'personalBest' => (int) GameScore::query()
                        ->when(
                            $user,
                            fn ($query) => $query->where('user_id', $user->id),
                            fn ($query) => $query->where('session_id', $sessionId)
                        )
                        ->max('score'),
                    'globalBest' => (int) GameScore::query()->max('score'),
                ],
                'leaderboard' => GameScore::query()
                    ->with('user:id,name')
                    ->latest('score')
                    ->latest('survival_seconds')
                    ->latest()
                    ->take(5)
                    ->get()
                    ->map(fn (GameScore $score) => [
                        'name' => $score->user?->name ?? 'Viesis',
                        'score' => $score->score,
                        'survival_seconds' => $score->survival_seconds,
                    ])
                    ->all(),
                'config' => [
                    'apiEnabled' => $recipeSearchService->apiEnabled(),
                    'aiEnabled' => $recipeSearchService->aiEnabled(),
                    'aiLabel' => $recipeSearchService->aiLabel(),
                ],
                'auth' => [
                    'isLoggedIn' => (bool) $user,
                    'isAdmin' => $user?->role === User::ROLE_ADMIN,
                    'userName' => $user?->name,
                ],
                'routes' => [
                    'search' => route('recipes.search'),
                    'toggleFavorite' => $user ? route('favorites.toggle') : null,
                    'storeCustomRecipe' => $user ? route('custom-recipes.store') : null,
                    'storeGameScore' => route('game-scores.store'),
                ],
                'csrfToken' => csrf_token(),
            ],
        ]);
    }

    protected function toPublicImageUrl(?string $imagePath): ?string
    {
        if (! $imagePath) {
            return null;
        }

        if (str_starts_with($imagePath, 'http://') || str_starts_with($imagePath, 'https://')) {
            return $imagePath;
        }

        return route('uploads.show', ['path' => ltrim($imagePath, '/')]);
    }
}
