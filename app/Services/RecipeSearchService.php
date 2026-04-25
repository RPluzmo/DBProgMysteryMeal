<?php

namespace App\Services;

use App\Models\CustomRecipe;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use JsonException;
use RuntimeException;

class RecipeSearchService
{
    public function __construct(
        protected IngredientNormalizer $normalizer
    ) {
    }

    public function search(string $source, array $ingredients, ?int $maxTime = null, bool $includeAiHelp = false): array
    {
        if ($source === 'ai') {
            return $this->searchWithAi($ingredients, $maxTime);
        }

        $recipes = array_merge(
            $this->searchLocalRecipes($ingredients, $maxTime),
            $this->searchApiRecipes($ingredients, $maxTime),
        );

        $recipes = $this->deduplicateRecipes($recipes);

        usort($recipes, function (array $left, array $right) {
            return [$right['match_percent'], count($left['missing_ingredients']), $left['cook_time'] ?? 999]
                <=>
                [$left['match_percent'], count($right['missing_ingredients']), $right['cook_time'] ?? 999];
        });

        if ($includeAiHelp && $this->aiEnabled() && count($recipes) > 0) {
            $recipes = $this->enhanceRecipesWithAi($ingredients, array_slice($recipes, 0, 6));
        }

        return $recipes;
    }

    protected function searchLocalRecipes(array $ingredients, ?int $maxTime = null): array
    {
        return CustomRecipe::query()
            ->when($maxTime, fn ($query) => $query->where('cook_minutes', '<=', $maxTime))
            ->latest()
            ->get()
            ->map(function (CustomRecipe $recipe) use ($ingredients) {
                $available = collect($recipe->ingredients ?? [])
                    ->filter(function (string $ingredient) use ($ingredients) {
                        return in_array($this->normalizer->normalize($ingredient), $ingredients, true);
                    })
                    ->values()
                    ->all();

                if ($available === []) {
                    return null;
                }

                $missing = collect($recipe->ingredients ?? [])
                    ->reject(fn (string $ingredient) => in_array($ingredient, $available, true))
                    ->values()
                    ->all();

                $matchPercent = (int) round(
                    count($available) / max(1, count($recipe->ingredients ?? [])) * 100
                );

                return [
                    'key' => 'custom-' . $recipe->id,
                    'source' => 'custom',
                    'title' => $recipe->title,
                    'image' => $recipe->image_url,
                    'cook_time' => $recipe->cook_minutes,
                    'servings' => null,
                    'match_percent' => $matchPercent,
                    'available_ingredients' => $available,
                    'missing_ingredients' => $missing,
                    'summary' => $recipe->description,
                    'instructions' => $recipe->steps ?? [],
                    'tips' => $recipe->tips ?? [],
                    'source_url' => null,
                    'serving_hint' => null,
                    'is_ai_generated' => false,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    protected function searchApiRecipes(array $ingredients, ?int $maxTime = null): array
    {
        if (! $this->apiEnabled()) {
            return [];
        }

        $ingredientQuery = implode(',', array_slice($ingredients, 0, 10));

        $foundResponse = Http::baseUrl(config('services.spoonacular.base_url'))
            ->timeout(20)
            ->get('/recipes/findByIngredients', [
                'ingredients' => $ingredientQuery,
                'number' => 12,
                'ranking' => 1,
                'ignorePantry' => false,
                'apiKey' => config('services.spoonacular.key'),
            ]);

        if ($foundResponse->failed()) {
            return [];
        }

        $foundRecipes = $foundResponse->json() ?? [];

        if ($foundRecipes === []) {
            return [];
        }

        $ids = implode(',', array_column($foundRecipes, 'id'));

        $detailsResponse = Http::baseUrl(config('services.spoonacular.base_url'))
            ->timeout(20)
            ->get('/recipes/informationBulk', [
                'ids' => $ids,
                'includeNutrition' => false,
                'apiKey' => config('services.spoonacular.key'),
            ]);

        $details = collect($detailsResponse->json() ?? [])->keyBy('id');

        return collect($foundRecipes)
            ->map(function (array $recipe) use ($details, $maxTime) {
                $detail = $details->get($recipe['id'], []);
                $cookTime = $detail['readyInMinutes'] ?? null;

                if ($maxTime && $cookTime && $cookTime > $maxTime) {
                    return null;
                }

                $availableIngredients = collect($recipe['usedIngredients'] ?? [])
                    ->pluck('name')
                    ->map(fn (string $item) => Str::title($item))
                    ->values()
                    ->all();

                $missingIngredients = collect($recipe['missedIngredients'] ?? [])
                    ->pluck('name')
                    ->map(fn (string $item) => Str::title($item))
                    ->values()
                    ->all();

                $usedCount = count($availableIngredients);
                $missingCount = count($missingIngredients);

                return [
                    'key' => 'api-' . $recipe['id'],
                    'source' => 'api',
                    'title' => $detail['title'] ?? $recipe['title'],
                    'image' => $detail['image'] ?? $recipe['image'] ?? null,
                    'cook_time' => $cookTime,
                    'servings' => $detail['servings'] ?? null,
                    'match_percent' => (int) round($usedCount / max(1, $usedCount + $missingCount) * 100),
                    'available_ingredients' => $availableIngredients,
                    'missing_ingredients' => $missingIngredients,
                    'summary' => Str::limit(strip_tags((string) ($detail['summary'] ?? '')), 220),
                    'instructions' => $this->extractInstructions($detail),
                    'tips' => [],
                    'source_url' => $detail['sourceUrl'] ?? null,
                    'serving_hint' => null,
                    'is_ai_generated' => false,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    protected function searchWithAi(array $ingredients, ?int $maxTime = null): array
    {
        if (! $this->aiEnabled()) {
            throw new RuntimeException('AI režīms nav pieejams, jo nav norādīta API atslēga izvēlētajam pakalpojuma sniedzējam.');
        }

        $schema = [
            'type' => 'object',
            'properties' => [
                'recipes' => [
                    'type' => 'array',
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'title' => ['type' => 'string'],
                            'summary' => ['type' => 'string'],
                            'cook_time' => ['type' => 'integer'],
                            'servings' => ['type' => 'integer'],
                            'available_ingredients' => [
                                'type' => 'array',
                                'items' => ['type' => 'string'],
                            ],
                            'missing_ingredients' => [
                                'type' => 'array',
                                'items' => ['type' => 'string'],
                            ],
                            'instructions' => [
                                'type' => 'array',
                                'items' => ['type' => 'string'],
                            ],
                            'tips' => [
                                'type' => 'array',
                                'items' => ['type' => 'string'],
                            ],
                            'serving_hint' => ['type' => 'string'],
                        ],
                        'required' => [
                            'title',
                            'summary',
                            'cook_time',
                            'servings',
                            'available_ingredients',
                            'missing_ingredients',
                            'instructions',
                            'tips',
                            'serving_hint',
                        ],
                        'additionalProperties' => false,
                    ],
                ],
            ],
            'required' => ['recipes'],
            'additionalProperties' => false,
        ];

        $responseData = $this->callAiProvider(
            systemPrompt: 'Tu esi kulinārijas asistents latviešu valodā. Atbildi tikai korektā JSON formātā.',
            userPrompt: sprintf(
                'Lietotāja produkti: %s. Izveido 3 reālistiskas receptes latviešu valodā. Ja ir norādīts maksimālais laiks, nepārsniedz to. Maksimālais gatavošanas laiks: %s minūtes. Norādi arī trūkstošās sastāvdaļas, lai recepti var pilnībā pabeigt.',
                implode(', ', $ingredients),
                $maxTime ?? 999
            ),
            schema: $schema
        );

        return collect($responseData['recipes'] ?? [])
            ->map(function (array $recipe) {
                $availableCount = count($recipe['available_ingredients'] ?? []);
                $missingCount = count($recipe['missing_ingredients'] ?? []);

                return [
                    'key' => 'ai-' . Str::slug($recipe['title']) . '-' . Str::lower(Str::random(6)),
                    'source' => 'ai',
                    'title' => $recipe['title'],
                    'image' => null,
                    'cook_time' => (int) $recipe['cook_time'],
                    'servings' => (int) $recipe['servings'],
                    'match_percent' => (int) round($availableCount / max(1, $availableCount + $missingCount) * 100),
                    'available_ingredients' => $recipe['available_ingredients'] ?? [],
                    'missing_ingredients' => $recipe['missing_ingredients'] ?? [],
                    'summary' => $recipe['summary'],
                    'instructions' => $recipe['instructions'] ?? [],
                    'tips' => $recipe['tips'] ?? [],
                    'source_url' => null,
                    'serving_hint' => $recipe['serving_hint'] ?? null,
                    'is_ai_generated' => true,
                ];
            })
            ->values()
            ->all();
    }

    protected function enhanceRecipesWithAi(array $ingredients, array $recipes): array
    {
        $schema = [
            'type' => 'object',
            'properties' => [
                'recipes' => [
                    'type' => 'array',
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'recipe_key' => ['type' => 'string'],
                            'tips' => [
                                'type' => 'array',
                                'items' => ['type' => 'string'],
                            ],
                            'smart_missing_ingredients' => [
                                'type' => 'array',
                                'items' => ['type' => 'string'],
                            ],
                            'serving_hint' => ['type' => 'string'],
                        ],
                        'required' => ['recipe_key', 'tips', 'smart_missing_ingredients', 'serving_hint'],
                        'additionalProperties' => false,
                    ],
                ],
            ],
            'required' => ['recipes'],
            'additionalProperties' => false,
        ];

        $compactRecipes = collect($recipes)->map(function (array $recipe) {
            return [
                'recipe_key' => $recipe['key'],
                'title' => $recipe['title'],
                'available_ingredients' => $recipe['available_ingredients'],
                'missing_ingredients' => $recipe['missing_ingredients'],
                'summary' => $recipe['summary'],
            ];
        })->values()->all();

        $responseData = $this->callAiProvider(
            systemPrompt: 'Tu esi palīgs, kas papildina receptes latviešu valodā. Atbildi tikai JSON formātā.',
            userPrompt: json_encode([
                'user_ingredients' => $ingredients,
                'recipes' => $compactRecipes,
                'task' => 'Katram ierakstam pievieno 2-3 īsus padomus, loģiski trūkstošos produktus un īsu serving_hint.',
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            schema: $schema
        );

        $enhancedByKey = collect($responseData['recipes'] ?? [])->keyBy('recipe_key');

        return collect($recipes)
            ->map(function (array $recipe) use ($enhancedByKey) {
                $extra = $enhancedByKey->get($recipe['key']);

                if (! $extra) {
                    return $recipe;
                }

                $recipe['tips'] = array_values(array_unique(array_merge(
                    $recipe['tips'] ?? [],
                    $extra['tips'] ?? [],
                )));

                $recipe['missing_ingredients'] = array_values(array_unique(array_merge(
                    $recipe['missing_ingredients'] ?? [],
                    $extra['smart_missing_ingredients'] ?? [],
                )));

                $recipe['serving_hint'] = $extra['serving_hint'] ?? null;

                return $recipe;
            })
            ->values()
            ->all();
    }

    protected function callAiProvider(string $systemPrompt, string $userPrompt, array $schema): array
    {
        return match ($this->aiProvider()) {
            'openai' => $this->callOpenAi($systemPrompt, $userPrompt, $schema),
            default => $this->callGemini($systemPrompt, $userPrompt, $schema),
        };
    }

    protected function callGemini(string $systemPrompt, string $userPrompt, array $schema): array
    {
        $response = Http::baseUrl(config('services.gemini.base_url'))
            ->acceptJson()
            ->withHeaders([
                'x-goog-api-key' => config('services.gemini.key'),
            ])
            ->timeout(45)
            ->post('/models/' . config('services.gemini.model') . ':generateContent', [
                'systemInstruction' => [
                    'parts' => [
                        ['text' => $systemPrompt],
                    ],
                ],
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [
                            ['text' => $userPrompt],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => 0.4,
                    'responseMimeType' => 'application/json',
                    'responseJsonSchema' => $schema,
                ],
            ]);

        if ($response->failed()) {
            $message = data_get($response->json(), 'error.message')
                ?? data_get($response->json(), 'message')
                ?? 'Neizdevās saņemt atbildi no Gemini API.';

            throw new RuntimeException($message);
        }

        $text = $this->extractGeminiText($response->json() ?? []);

        if (! $text) {
            throw new RuntimeException('Gemini neatgrieza derīgu JSON tekstu.');
        }

        try {
            return json_decode($text, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            throw new RuntimeException('Gemini atgrieza nederīgu JSON atbildi.');
        }
    }

    protected function callOpenAi(string $systemPrompt, string $userPrompt, array $schema): array
    {
        $response = Http::baseUrl(config('services.openai.base_url'))
            ->withToken(config('services.openai.key'))
            ->acceptJson()
            ->timeout(45)
            ->post('/responses', [
                'model' => config('services.openai.model'),
                'input' => [
                    [
                        'role' => 'system',
                        'content' => $systemPrompt,
                    ],
                    [
                        'role' => 'user',
                        'content' => $userPrompt,
                    ],
                ],
                'text' => [
                    'format' => [
                        'type' => 'json_schema',
                        'strict' => true,
                        'schema' => $schema,
                    ],
                ],
            ]);

        if ($response->failed()) {
            $message = data_get($response->json(), 'error.message')
                ?? data_get($response->json(), 'message')
                ?? 'Neizdevās saņemt atbildi no OpenAI API.';

            throw new RuntimeException($message);
        }

        $payload = $response->json();
        $text = $this->extractOpenAiText($payload);

        if (! $text) {
            throw new RuntimeException('OpenAI neatgrieza derīgu JSON tekstu.');
        }

        try {
            return json_decode($text, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            throw new RuntimeException('OpenAI atgrieza nederīgu JSON atbildi.');
        }
    }

    protected function extractGeminiText(array $payload): ?string
    {
        foreach (($payload['candidates'] ?? []) as $candidate) {
            foreach (data_get($candidate, 'content.parts', []) as $part) {
                if (isset($part['text'])) {
                    return $part['text'];
                }
            }
        }

        return null;
    }

    protected function extractOpenAiText(array $payload): ?string
    {
        foreach (($payload['output'] ?? []) as $item) {
            foreach (($item['content'] ?? []) as $content) {
                if (($content['type'] ?? null) === 'output_text' && isset($content['text'])) {
                    return $content['text'];
                }
            }
        }

        return null;
    }

    protected function extractInstructions(array $detail): array
    {
        $steps = collect($detail['analyzedInstructions'][0]['steps'] ?? [])
            ->pluck('step')
            ->filter()
            ->values()
            ->all();

        if ($steps !== []) {
            return $steps;
        }

        $raw = strip_tags((string) ($detail['instructions'] ?? ''));

        if ($raw === '') {
            return ['Skaties oriģinālo receptes avotu detalizētām instrukcijām.'];
        }

        return collect(preg_split('/(?<=[.!?])\s+/', $raw) ?: [])
            ->map(fn (string $sentence) => trim($sentence))
            ->filter()
            ->take(6)
            ->values()
            ->all();
    }

    protected function deduplicateRecipes(array $recipes): array
    {
        $seen = [];
        $unique = [];

        foreach ($recipes as $recipe) {
            $signature = Str::lower(trim($recipe['title'])) . '|' . ($recipe['source'] ?? '');

            if (isset($seen[$signature])) {
                continue;
            }

            $seen[$signature] = true;
            $unique[] = $recipe;
        }

        return $unique;
    }

    public function apiEnabled(): bool
    {
        return filled(config('services.spoonacular.key'));
    }

    public function aiEnabled(): bool
    {
        return match ($this->aiProvider()) {
            'openai' => filled(config('services.openai.key')),
            default => filled(config('services.gemini.key')),
        };
    }

    public function aiLabel(): string
    {
        return match ($this->aiProvider()) {
            'openai' => 'OpenAI',
            default => 'Gemini',
        };
    }

    protected function aiProvider(): string
    {
        return (string) config('services.ai.provider', 'gemini');
    }
}
