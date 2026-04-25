<section class="panel" id="custom-recipes">
    <div class="panel__head">
        <h2>Pievieno savu recepti</h2>
        <p>
            {{ $appData['auth']['isLoggedIn'] ? 'Saglabā recepti savam kontam un parādi to citiem lietotājiem.' : 'Lai pievienotu savu recepti, nepieciešams ielogoties.' }}
        </p>
    </div>

    @if ($appData['auth']['isLoggedIn'])
        <form id="custom-recipe-form" class="form-stack" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="form-field">
                    <label for="title">Nosaukums</label>
                    <input type="text" id="title" name="title" placeholder="Mana recepte" required>
                </div>

                <div class="form-field">
                    <label for="cook_minutes">Laiks minūtēs</label>
                    <input type="number" id="cook_minutes" name="cook_minutes" min="1" max="300" placeholder="25" required>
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
                    <label for="image_file">Attēls no datora</label>
                    <input id="image_file" type="file" name="image_file" accept="image/*" required>
                </div>
            </div>

            <div class="form-field">
                <label for="description">Apraksts</label>
                <textarea id="description" name="description" rows="3" placeholder="Īss receptes apraksts" required></textarea>
            </div>

            <div class="form-field">
                <label for="ingredients_text">Sastāvdaļas, katra jaunā rindā</label>
                <textarea id="ingredients_text" name="ingredients_text" rows="5" placeholder="Piens&#10;Siers&#10;Makaroni" required></textarea>
            </div>

            <div class="form-field">
                <label for="steps_text">Pagatavošanas soļi, katrs jaunā rindā</label>
                <textarea id="steps_text" name="steps_text" rows="5" placeholder="Uzvāri makaronus&#10;Pagatavo mērci&#10;Sajauc kopā" required></textarea>
            </div>

            <div class="form-field">
                <label for="tips_text">Padomi, katrs jaunā rindā</label>
                <textarea id="tips_text" name="tips_text" rows="3" placeholder="Pasniedz karstu&#10;Pievieno vairāk siera"></textarea>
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
