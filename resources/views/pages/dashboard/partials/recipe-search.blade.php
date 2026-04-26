@php($ingredientCatalog = $appData['ingredientCatalog'] ?? [])

<section class="panel" id="recipes">
    <div class="panel__head">
        <h2>Recepšu meklēšana</h2>
    </div>

    <form id="recipe-search-form" class="form-stack">
        <div class="form-field">
            <label for="ingredients">Produkti</label>
            <textarea
                id="ingredients"
                name="ingredients"
                rows="5"
                placeholder="piens, siers, makaroni, vista, tomati..."
            ></textarea>
            <div class="recipe-picker-actions">
                <button
                    id="ingredient-picker-open"
                    type="button"
                    class="button button--secondary"
                    {{ count($ingredientCatalog) > 0 ? '' : 'disabled' }}
                >
                    Atvērt sastāvdaļu izvēles sarakstu
                </button>
            </div>
        </div>

        <div class="form-grid">
            <div class="form-field">
                <label for="source">Avots</label>
                <select name="source" id="source">
                    <option value="api">Spoonfull API</option>
                    <option value="ai">{{ $appData['config']['aiLabel'] ?? 'MI asistents' }}</option>
                </select>
            </div>

            <div class="form-field">
                <label for="max_time">Maksimālais gatavošanas laiks</label>
                <select name="max_time" id="max_time">
                    <option value="">Bez limita</option>
                    <option value="15">Līdz 15 min</option>
                    <option value="30">Līdz 30 min</option>
                    <option value="45">Līdz 45 min</option>
                    <option value="60">Līdz 60 min</option>
                </select>
            </div>
        </div>

        <label class="checkbox-field">
            <input type="checkbox" name="include_partial" value="1">
            <span>Rādīt arī receptes, kurām pietrūkst sastāvdaļas</span>
        </label>

        <label class="checkbox-field">
            <input
                type="checkbox"
                name="include_ai_help"
                value="1"
                {{ $appData['config']['aiEnabled'] ? '' : 'disabled' }}
            >
            <span>API rezultatiem pievienot {{ $appData['config']['aiLabel'] ?? 'MI asistenta' }} padomus</span>
        </label>

        <div class="status-row">
            <span class="status-badge {{ $appData['config']['apiEnabled'] ? 'status-badge--ok' : 'status-badge--warn' }}">
                API: {{ $appData['config']['apiEnabled'] ? 'konfigurets' : 'nav konfigurets' }}
            </span>

            <span class="status-badge {{ $appData['config']['aiEnabled'] ? 'status-badge--ok' : 'status-badge--warn' }}">
                {{ $appData['config']['aiLabel'] ?? 'MI asistents' }}: {{ $appData['config']['aiEnabled'] ? 'konfigurets' : 'nav konfigurets' }}
            </span>
        </div>

        <button type="submit" class="button button--primary">Meklēt receptes</button>
    </form>

    <div id="search-feedback" class="feedback"></div>

    <div id="ingredient-picker-modal" class="ingredient-picker" hidden>
        <button type="button" class="ingredient-picker__backdrop" data-action="ingredient-picker-close" aria-label="Aizvert popup"></button>
        <div class="ingredient-picker__dialog" role="dialog" aria-modal="true" aria-labelledby="ingredient-picker-title">
            <div class="ingredient-picker__header">
                <button type="button" class="button button--secondary" data-action="ingredient-picker-close">Aizvert</button>
            </div>

            <br><br>
            <p class="helper-text">
    
                Izvēlētas: <strong id="ingredient-picker-selected-count">0</strong>
            </p>

            <div class="ingredient-picker__groups">
                @foreach ($ingredientCatalog as $group)
                    <section
                        class="ingredient-group"
                        style="--ingredient-group-bg: {{ $group['color'] }}; --ingredient-group-accent: {{ $group['accent'] }};"
                    >
                        <h4>{{ $group['emoji'] ?? '*' }} {{ $group['label'] }}</h4>
                        <div class="ingredient-chip-list">
                            @foreach ($group['items'] as $item)
                                <button
                                    type="button"
                                    class="ingredient-chip"
                                    data-action="ingredient-select"
                                    data-normalized="{{ $item['normalized'] }}"
                                    data-value="{{ $item['label'] }}"
                                    data-group="{{ $group['key'] }}"
                                >
                                    <span class="ingredient-chip__emoji">{{ $item['emoji'] ?? '*' }}</span>
                                    <span>{{ $item['label'] }}</span>
                                </button>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>

            <div class="ingredient-picker__footer">
                <button type="button" id="ingredient-picker-clear" class="button button--secondary">Notīrīt izvēli</button>
                <button type="button" id="ingredient-picker-apply" class="button button--primary">Izvēlēties</button>
            </div>
        </div>
    </div>
</section>
