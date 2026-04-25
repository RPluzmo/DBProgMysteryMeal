<section class="panel" id="recipes">
    <div class="panel__head">
        <h2>Recesu meklesana</h2>
        <p>Ievadi produktus, atdalot tos ar komatiem vai jaunam rindam.</p>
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
        </div>

        <div class="form-grid">
            <div class="form-field">
                <label for="source">Avots</label>
                <select name="source" id="source">
                    <option value="api">Recipes API</option>
                    <option value="ai">{{ $appData['config']['aiLabel'] ?? 'AI asistents' }}</option>
                </select>
            </div>

            <div class="form-field">
                <label for="max_time">Maksimalais gatavosanas laiks</label>
                <select name="max_time" id="max_time">
                    <option value="">Bez limita</option>
                    <option value="15">Lidz 15 min</option>
                    <option value="30">Lidz 30 min</option>
                    <option value="45">Lidz 45 min</option>
                    <option value="60">Lidz 60 min</option>
                </select>
            </div>
        </div>

        <label class="checkbox-field">
            <input type="checkbox" name="include_partial" value="1">
            <span>Radit ari receptes, kuram pietrukst sastavdalas</span>
        </label>

        <label class="checkbox-field">
            <input
                type="checkbox"
                name="include_ai_help"
                value="1"
                {{ $appData['config']['aiEnabled'] ? '' : 'disabled' }}
            >
            <span>API rezultatiem pievienot {{ $appData['config']['aiLabel'] ?? 'AI asistenta' }} padomus un trukstosas sastavdalas</span>
        </label>

        <div class="status-row">
            <span class="status-badge {{ $appData['config']['apiEnabled'] ? 'status-badge--ok' : 'status-badge--warn' }}">
                API: {{ $appData['config']['apiEnabled'] ? 'konfigurets' : 'nav konfigurets' }}
            </span>

            <span class="status-badge {{ $appData['config']['aiEnabled'] ? 'status-badge--ok' : 'status-badge--warn' }}">
                {{ $appData['config']['aiLabel'] ?? 'AI asistents' }}: {{ $appData['config']['aiEnabled'] ? 'konfigurets' : 'nav konfigurets' }}
            </span>
        </div>

        <button type="submit" class="button button--primary">Meklet receptes</button>
    </form>

    <div id="search-feedback" class="feedback"></div>
</section>
