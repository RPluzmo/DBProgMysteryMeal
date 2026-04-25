<?php

namespace App\Http\Controllers;

use App\Services\IngredientNormalizer;
use App\Services\RecipeSearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Throwable;

class RecipeController extends Controller
{
    public function __construct(
        protected IngredientNormalizer $normalizer,
        protected RecipeSearchService $recipeSearchService,
    ) {
    }

    public function search(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'ingredients' => ['required', 'string', 'max:1500'],
            'source' => ['required', 'in:api,ai'],
            'max_time' => ['nullable', 'integer', 'min:1', 'max:300'],
            'include_ai_help' => ['nullable', 'boolean'],
            'include_partial' => ['nullable', 'boolean'],
        ], [
            'ingredients.required' => 'Lūdzu ievadi vismaz vienu produktu.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $validated = $validator->validated();
        $ingredients = $this->normalizer->parse($validated['ingredients']);

        if ($ingredients === []) {
            return response()->json([
                'message' => 'Produktu saraksts ir tukšs vai nederīgs.',
            ], 422);
        }

        try {
            $includePartial = (bool) ($validated['include_partial'] ?? false);

            $recipes = $this->recipeSearchService->search(
                $validated['source'],
                $ingredients,
                isset($validated['max_time']) ? (int) $validated['max_time'] : null,
                (bool) ($validated['include_ai_help'] ?? false),
                $includePartial,
            );

            if ($recipes === []) {
                return response()->json([
                    'message' => $includePartial
                        ? 'No ievadītajiem produktiem receptes neizdevās atrast.'
                        : 'Pilnas receptes ar tikai šiem produktiem neizdevās atrast. Pamēģini atzīmēt izvēli receptēm ar trūkstošām sastāvdaļām.',
                ], 422);
            }

            return response()->json([
                'message' => 'Receptes atrastas veiksmīgi.',
                'recipes' => $recipes,
                'normalized_ingredients' => $ingredients,
            ]);
        } catch (Throwable $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        }
    }
}
