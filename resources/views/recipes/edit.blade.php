<x-layout title="Rediģēt manu recepti">
    <section class="panel panel-page">
        <div class="panel__head">
            <h2>Rediģēt manu recepti</h2>
        </div>

        <form method="POST" action="{{ route('custom-recipes.update', $recipe) }}" class="form-stack" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-field">
                    <label for="title">Nosaukums</label>
                    <input id="title" type="text" name="title" value="{{ old('title', $recipe->title) }}" required>
                </div>

                <div class="form-field">
                    <label for="cook_minutes">Laiks minutēs</label>
                    <input id="cook_minutes" type="number" name="cook_minutes" min="1" max="300" value="{{ old('cook_minutes', $recipe->cook_minutes) }}" required>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-field">
                    <label for="difficulty">Sarežģītība</label>
                    <select id="difficulty" name="difficulty">
                        <option value="Viegli" @selected(old('difficulty', $recipe->difficulty) === 'Viegli')>Viegli</option>
                        <option value="Vidēji" @selected(old('difficulty', $recipe->difficulty) === 'Vidēji')>Vidēji</option>
                        <option value="Grūti" @selected(old('difficulty', $recipe->difficulty) === 'Grūti')>Grūti</option>
                    </select>
                </div>

                <div class="form-field">
                    <label for="image_file">Attēla aušupielāde</label>
                    <input id="image_file" type="file" name="image_file" accept="image/*">
                </div>
            </div>

            @if ($imageUrl)
                <div class="form-field">
                    <label>Esošais attels</label>
                    <img src="{{ $imageUrl }}" alt="Recipe image" class="form-preview-image">
                </div>
            @endif

            <div class="form-field">
                <label for="description">Apraksts</label>
                <textarea id="description" name="description" rows="3" required>{{ old('description', $recipe->description) }}</textarea>
            </div>

            <div class="form-field">
                <label for="ingredients_text">Sastāvdaļas, katra jauna rindā</label>
                <textarea id="ingredients_text" name="ingredients_text" rows="6" required>{{ old('ingredients_text', implode(PHP_EOL, $recipe->ingredients ?? [])) }}</textarea>
            </div>

            <div class="form-field">
                <label for="steps_text">Soļi, katrs jauna rindā</label>
                <textarea id="steps_text" name="steps_text" rows="6" required>{{ old('steps_text', implode(PHP_EOL, $recipe->steps ?? [])) }}</textarea>
            </div>

            <div class="form-field">
                <label for="tips_text">Padomi, katrs jauna rindā</label>
                <textarea id="tips_text" name="tips_text" rows="4">{{ old('tips_text', implode(PHP_EOL, $recipe->tips ?? [])) }}</textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="button button--primary">Saglabāt izmaiņas</button>
                <a href="{{ route('dashboard') }}" class="button button--secondary">Atpakaļ</a>
            </div>
        </form>
    </section>
</x-layout>
