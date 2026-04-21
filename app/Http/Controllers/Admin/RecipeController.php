<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomRecipe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateRecipe($request);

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
        ]);
    }

    public function update(Request $request, CustomRecipe $recipe): RedirectResponse
    {
        $recipe->update($this->validateRecipe($request));

        return redirect()
            ->route('admin.recipes.index')
            ->with('status', 'Recepte atjaunināta.');
    }

    public function destroy(CustomRecipe $recipe): RedirectResponse
    {
        $recipe->delete();

        return redirect()
            ->route('admin.recipes.index')
            ->with('status', 'Recepte izdzēsta.');
    }

    protected function validateRecipe(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'cook_minutes' => ['required', 'integer', 'min:1', 'max:300'],
            'difficulty' => ['required', 'in:Viegli,Vidēji,Grūti'],
            'image_url' => ['nullable', 'url', 'max:2048'],
            'ingredients_text' => ['required', 'string'],
            'steps_text' => ['required', 'string'],
            'tips_text' => ['nullable', 'string'],
        ]);

        $data = $validator->validate();

        return [
            'title' => $data['title'],
            'description' => $data['description'],
            'cook_minutes' => $data['cook_minutes'],
            'difficulty' => $data['difficulty'],
            'image_url' => $data['image_url'] ?: null,
            'ingredients' => $this->linesToArray($data['ingredients_text']),
            'steps' => $this->linesToArray($data['steps_text']),
            'tips' => $this->linesToArray($data['tips_text'] ?? ''),
        ];
    }

    protected function linesToArray(string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text) ?: [])));
    }
}
