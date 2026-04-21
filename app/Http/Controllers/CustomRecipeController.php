<?php

namespace App\Http\Controllers;

use App\Models\CustomRecipe;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomRecipeController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'cook_minutes' => ['required', 'integer', 'min:1', 'max:300'],
            'difficulty' => ['required', 'in:Viegli,Vidēji,Grūti'],
            'image_url' => ['nullable', 'url', 'max:2048'],
            'ingredients' => ['required', 'array', 'min:1'],
            'ingredients.*' => ['required', 'string', 'max:120'],
            'steps' => ['required', 'array', 'min:1'],
            'steps.*' => ['required', 'string', 'max:500'],
            'tips' => ['nullable', 'array'],
            'tips.*' => ['nullable', 'string', 'max:250'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $data = $validator->validated();

        $recipe = CustomRecipe::create([
            'user_id' => $request->user()?->id,
            'created_by_session_id' => $request->session()->getId(),
            'title' => $data['title'],
            'description' => $data['description'],
            'cook_minutes' => $data['cook_minutes'],
            'difficulty' => $data['difficulty'],
            'image_url' => $data['image_url'] ?? null,
            'ingredients' => array_values(array_filter($data['ingredients'])),
            'steps' => array_values(array_filter($data['steps'])),
            'tips' => array_values(array_filter($data['tips'] ?? [])),
        ]);

        return response()->json([
            'message' => 'Tava recepte veiksmīgi saglabāta.',
            'recipe' => [
                'key' => 'custom-' . $recipe->id,
                'source' => 'custom',
                'title' => $recipe->title,
                'image' => $recipe->image_url,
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
                'author' => $request->user()?->name,
            ],
        ]);
    }
}
