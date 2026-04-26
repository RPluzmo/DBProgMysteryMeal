<section class="panel" id="favorites">
    <div class="panel__head">
        <h2>Favorīti</h2>
        <p>
            {{ $appData['auth']['isLoggedIn'] ? 'Šeit saglabājas tavas iecienītākās receptes.' : 'Ielogojies, lai saglabātu receptes savā favorītu sarakstā.' }}
        </p>
    </div>

    <div id="favorites-list" class="card-grid card-grid--recipes-4"></div>
</section>
