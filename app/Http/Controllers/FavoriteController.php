<?php

namespace App\Http\Controllers;

use App\Models\FavoriteRecipe;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FavoriteController extends Controller
{
    public function toggle(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'recipe' => ['required', 'array'],
            'recipe.key' => ['required', 'string', 'max:255'],
            'recipe.source' => ['required', 'string', 'max:50'],
            'recipe.title' => ['required', 'string', 'max:255'],
            'recipe.image' => ['nullable', 'string', 'max:2048'],
            'recipe.cook_time' => ['nullable', 'integer', 'min:0', 'max:500'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $sessionId = $request->session()->getId();
        $user = $request->user();
        $recipe = $validator->validated()['recipe'];

        $favorite = FavoriteRecipe::query()
            ->when(
                $user,
                fn ($query) => $query->where('user_id', $user->id),
                fn ($query) => $query->where('session_id', $sessionId)
            )
            ->where('recipe_key', $recipe['key'])
            ->first();

        if ($favorite) {
            $favorite->delete();

            return response()->json([
                'message' => 'Recepte noņemta no favorītiem.',
                'status' => 'removed',
            ]);
        }

        FavoriteRecipe::create([
            'user_id' => $user?->id,
            'session_id' => $sessionId,
            'recipe_key' => $recipe['key'],
            'source' => $recipe['source'],
            'title' => $recipe['title'],
            'image_url' => $recipe['image'] ?? null,
            'cook_minutes' => $recipe['cook_time'] ?? null,
            'payload' => $recipe,
        ]);

        return response()->json([
            'message' => 'Recepte pievienota favorītiem.',
            'status' => 'added',
        ]);
    }
}
