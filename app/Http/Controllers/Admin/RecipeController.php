<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomRecipe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class RecipeController extends Controller
{
    public function index(): View
    {
        return view('admin.recipes.index', [
            'recipes' => CustomRecipe::query()->with('user:id,name')->latest()->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('admin.recipes.form', [
            'recipe' => new CustomRecipe(),
            'mode' => 'create',
            'imageUrl' => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateRecipe($request, null);

        CustomRecipe::create(array_merge($data, [
            'user_id' => $request->user()->id,
            'created_by_session_id' => $request->session()->getId(),
        ]));

        return redirect()
            ->route('admin.recipes.index')
            ->with('status', 'Recepte izveidota.');
    }

    public function edit(CustomRecipe $recipe): View
    {
        return view('admin.recipes.form', [
            'recipe' => $recipe,
            'mode' => 'edit',
            'imageUrl' => $this->toPublicImageUrl($recipe->image_url),
        ]);
    }

    public function update(Request $request, CustomRecipe $recipe): RedirectResponse
    {
        $recipe->update($this->validateRecipe($request, $recipe));

        return redirect()
            ->route('admin.recipes.index')
            ->with('status', 'Recepte atjauninata.');
    }

    public function destroy(CustomRecipe $recipe): RedirectResponse
    {
        if ($this->isLocalStoredPath($recipe->image_url)) {
            Storage::disk('public')->delete($recipe->image_url);
        }

        $recipe->delete();

        return redirect()
            ->route('admin.recipes.index')
            ->with('status', 'Recepte izdzesta.');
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
            'ingredients_text' => ['required', 'string'],
            'steps_text' => ['required', 'string'],
            'tips_text' => ['nullable', 'string'],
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
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text) ?: [])));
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
