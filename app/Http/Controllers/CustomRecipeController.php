<?php

namespace App\Http\Controllers;

use App\Models\CustomRecipe;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CustomRecipeController extends Controller
{
    public function image(string $path): BinaryFileResponse
    {
        if (str_contains($path, '..')) {
            abort(404);
        }

        abort_unless(Storage::disk('public')->exists($path), 404);

        return response()->file(Storage::disk('public')->path($path));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validateRecipe($request, null);

        $recipe = CustomRecipe::create([
            'user_id' => $request->user()?->id,
            'created_by_session_id' => $request->session()->getId(),
            'title' => $data['title'],
            'description' => $data['description'],
            'cook_minutes' => $data['cook_minutes'],
            'difficulty' => $data['difficulty'],
            'image_url' => $data['image_url'],
            'ingredients' => $data['ingredients'],
            'steps' => $data['steps'],
            'tips' => $data['tips'],
        ]);

        return response()->json([
            'message' => 'Tava recepte veiksmigi saglabata.',
            'recipe' => [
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
                'author' => $request->user()?->name,
                'can_edit' => true,
                'edit_url' => route('custom-recipes.edit', $recipe),
            ],
        ]);
    }

    public function edit(Request $request, CustomRecipe $customRecipe): View
    {
        $this->ensureCanManage($request, $customRecipe);

        return view('recipes.edit', [
            'recipe' => $customRecipe,
            'imageUrl' => $this->toPublicImageUrl($customRecipe->image_url),
        ]);
    }

    public function update(Request $request, CustomRecipe $customRecipe): RedirectResponse
    {
        $this->ensureCanManage($request, $customRecipe);
        $data = $this->validateRecipe($request, $customRecipe);

        $customRecipe->update([
            'title' => $data['title'],
            'description' => $data['description'],
            'cook_minutes' => $data['cook_minutes'],
            'difficulty' => $data['difficulty'],
            'image_url' => $data['image_url'],
            'ingredients' => $data['ingredients'],
            'steps' => $data['steps'],
            'tips' => $data['tips'],
        ]);

        return redirect()
            ->route('dashboard')
            ->with('status', 'Recepte veiksmigi atjauninata.');
    }

    protected function validateRecipe(Request $request, ?CustomRecipe $recipe): array
    {
        $imageRule = $recipe && $recipe->image_url
            ? ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120']
            : ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'];

        $validator = Validator::make($request->all(), [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'cook_minutes' => ['required', 'integer', 'min:1', 'max:300'],
            'difficulty' => ['required', 'in:Viegli,Vidēji,Grūti'],
            'image_file' => $imageRule,
            'ingredients_text' => ['required', 'string', 'max:4000'],
            'steps_text' => ['required', 'string', 'max:6000'],
            'tips_text' => ['nullable', 'string', 'max:2500'],
        ]);

        $data = $validator->validate();

        $imagePath = $recipe?->image_url;

        if ($request->hasFile('image_file')) {
            if ($recipe && $this->isLocalStoredPath($recipe->image_url)) {
                Storage::disk('public')->delete($recipe->image_url);
            }

            $imagePath = $request->file('image_file')->store('recipe-images', 'public');
        }

        return [
            'title' => $data['title'],
            'description' => $data['description'],
            'cook_minutes' => (int) $data['cook_minutes'],
            'difficulty' => $data['difficulty'],
            'image_url' => $imagePath,
            'ingredients' => $this->linesToArray($data['ingredients_text']),
            'steps' => $this->linesToArray($data['steps_text']),
            'tips' => $this->linesToArray($data['tips_text'] ?? ''),
        ];
    }

    protected function linesToArray(string $text): array
    {
        return array_values(array_filter(array_map(
            'trim',
            preg_split('/\r\n|\r|\n/', $text) ?: []
        )));
    }

    protected function ensureCanManage(Request $request, CustomRecipe $recipe): void
    {
        $user = $request->user();

        if (! $user) {
            abort(403);
        }

        $isOwner = $recipe->user_id !== null && (int) $recipe->user_id === (int) $user->id;
        $isAdmin = method_exists($user, 'isAdmin') && $user->isAdmin();

        if (! $isOwner && ! $isAdmin) {
            abort(403);
        }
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

    protected function isLocalStoredPath(?string $path): bool
    {
        if (! $path) {
            return false;
        }

        return ! str_starts_with($path, 'http://') && ! str_starts_with($path, 'https://');
    }
}
