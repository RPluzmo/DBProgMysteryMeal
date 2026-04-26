<section class="panel" id="game">
    <div class="panel__head">
        <h2>Mini-game: Raining Food</h2>
        <p>Noķer tikai ēdienu. Ja noķersi svešķermeni, spēle beigsies.</p>
    </div>

    <div class="game-stats">
        <div class="stat-box">
            <span>Rezultāts</span>
            <strong id="game-score">0</strong>
        </div>

        <div class="stat-box">
            <span>Laiks</span>
            <strong id="game-time">0s</strong>
        </div>

        <div class="stat-box">
            <span>Tavs rekords</span>
            <strong id="personal-best">{{ $appData['scores']['personalBest'] }}</strong>
        </div>

        <div class="stat-box">
            <span>Globālais rekords</span>
            <strong id="global-best">{{ $appData['scores']['globalBest'] }}</strong>
        </div>
    </div>

    <div class="game-toolbar">
        <button id="game-start-btn" type="button" class="button button--primary">Sakt speli</button>
        <span class="game-toolbar__hint">Bīdi "Grozu" ar peli vai tastatūras A / D pogām</span>
    </div>

    <div class="game-mode-switch" id="game-mode-switch">
        <button id="game-mode-gradual" type="button" class="button button--secondary is-active">Pakāpenisks ātrums</button>
        <button id="game-mode-fast" type="button" class="button button--secondary">Ātrs režīms</button>
    </div>

    <canvas id="game-canvas" width="960" height="520"></canvas>
    <div id="game-status" class="feedback"></div>

    <div class="leaderboard-preview">
        <div class="panel__head panel__head--compact">
            <h2>Top 5 rezultāti</h2>
            <a href="{{ route('leaderboard') }}">Skatīt pilno leaderboard</a>
        </div>

        @if (count($appData['leaderboard']) > 0)
            <div class="leaderboard-list">
                @foreach ($appData['leaderboard'] as $entry)
                    <div class="leaderboard-item">
                        <strong>{{ $entry['name'] }}</strong>
                        <span>{{ $entry['score'] }} punkti</span>
                        <span>{{ $entry['survival_seconds'] }} s</span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <div>
                    <strong>Vēl nav rezultātu</strong>
                </div>
            </div>
        @endif
    </div>
</section>
