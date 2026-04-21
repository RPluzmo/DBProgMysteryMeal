<section class="panel" id="custom-recipes">
    <div class="panel__head">
        <h2>Pievieno savu recepti</h2>
        <p>
            {{ $appData['auth']['isLoggedIn'] ? 'Saglabā recepti savam kontam un parādi to citiem lietotājiem.' : 'Lai pievienotu savu recepti, nepieciešams ielogoties.' }}
        </p>
    </div>

    @if ($appData['auth']['isLoggedIn'])
        <form id="custom-recipe-form" class="form-stack">
            <div class="form-grid">
                <div class="form-field">
                    <label for="title">Nosaukums</label>
                    <input type="text" id="title" name="title" placeholder="Mana recepte">
                </div>

                <div class="form-field">
                    <label for="cook_minutes">Laiks minūtēs</label>
                    <input type="number" id="cook_minutes" name="cook_minutes" min="1" max="300" placeholder="25">
                </div>
            </div>

            <div class="form-grid">
                <div class="form-field">
                    <label for="difficulty">Sarežģītība</label>
                    <select id="difficulty" name="difficulty">
                        <option value="Viegli">Viegli</option>
                        <option value="Vidēji">Vidēji</option>
                        <option value="Grūti">Grūti</option>
                    </select>
                </div>

                <div class="form-field">
                    <label for="image_url">Attēla URL</label>
                    <input type="url" id="image_url" name="image_url" placeholder="https://...">
                </div>
            </div>

            <div class="form-field">
                <label for="description">Apraksts</label>
                <textarea id="description" name="description" rows="3" placeholder="Īss receptes apraksts"></textarea>
            </div>

            <div class="form-field">
                <label for="custom_ingredients">Sastāvdaļas, katra jaunā rindā</label>
                <textarea id="custom_ingredients" name="ingredients" rows="5" placeholder="Piens&#10;Siers&#10;Makaroni"></textarea>
            </div>

            <div class="form-field">
                <label for="steps">Pagatavošanas soļi, katrs jaunā rindā</label>
                <textarea id="steps" name="steps" rows="5" placeholder="Uzvāri makaronus&#10;Pagatavo mērci&#10;Sajauc kopā"></textarea>
            </div>

            <div class="form-field">
                <label for="tips">Padomi, katrs jaunā rindā</label>
                <textarea id="tips" name="tips" rows="3" placeholder="Pasniedz karstu&#10;Pievieno vairāk siera"></textarea>
            </div>

            <button type="submit" class="button button--primary">Saglabāt recepti</button>
        </form>
    @else
        <div class="empty-state">
            <div>
                <strong>Autorizācija nepieciešama</strong>
                <p>Izveido kontu vai ielogojies, lai pievienotu savu recepti.</p>
                <div class="empty-state__actions">
                    <a href="{{ route('login') }}" class="button button--secondary">Ielogoties</a>
                    <a href="{{ route('register') }}" class="button button--primary">Reģistrēties</a>
                </div>
            </div>
        </div>
    @endif

    <div id="custom-feedback" class="feedback"></div>
</section>
