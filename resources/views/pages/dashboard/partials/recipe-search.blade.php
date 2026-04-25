<section class="panel" id="recipes">
    <div class="panel__head">
        <h2>Recepšu meklēšana</h2>
        <p>Ievadi produktus, atdalot tos ar komatiem vai jaunām rindām.</p>
    </div>

    <form id="recipe-search-form" class="form-stack">
        <div class="form-field">
            <label for="ingredients">Produkti</label>
            <textarea
                id="ingredients"
                name="ingredients"
                rows="5"
                placeholder="piens, siers, makaroni, vista, tomāti..."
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
            <span>API rezultātiem pievienot {{ $appData['config']['aiLabel'] ?? 'AI asistenta' }} padomus un trūkstošās sastāvdaļas</span>
        </label>

        <div class="status-row">
            <span class="status-badge {{ $appData['config']['apiEnabled'] ? 'status-badge--ok' : 'status-badge--warn' }}">
                API: {{ $appData['config']['apiEnabled'] ? 'konfigurēts' : 'nav konfigurēts' }}
            </span>

            <span class="status-badge {{ $appData['config']['aiEnabled'] ? 'status-badge--ok' : 'status-badge--warn' }}">
                {{ $appData['config']['aiLabel'] ?? 'AI asistents' }}: {{ $appData['config']['aiEnabled'] ? 'konfigurēts' : 'nav konfigurēts' }}
            </span>
        </div>

        <button type="submit" class="button button--primary">Meklēt receptes</button>
    </form>

    <div id="search-feedback" class="feedback"></div>
</section>
