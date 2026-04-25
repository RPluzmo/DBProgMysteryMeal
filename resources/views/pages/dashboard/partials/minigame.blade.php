<section class="panel" id="game">
    <div class="panel__head">
        <h2>Mini-game: Raining Food</h2>
        <p>Noker tikai edienu. Ja nokersi sveskermeni vai junk-food objektu, spele beigsies.</p>
    </div>

    <div class="game-stats">
        <div class="stat-box">
            <span>Rezultats</span>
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
            <span>Globalais rekords</span>
            <strong id="global-best">{{ $appData['scores']['globalBest'] }}</strong>
        </div>
    </div>

    <div class="game-toolbar">
        <button id="game-start-btn" type="button" class="button button--primary">Sakt speli</button>
        <span class="game-toolbar__hint">Kontrole: pele vai tastaturas bultinas / A D</span>
    </div>

    <div class="game-mode-switch" id="game-mode-switch">
        <button id="game-mode-gradual" type="button" class="button button--secondary is-active">Pakaspenisks atrums</button>
        <button id="game-mode-fast" type="button" class="button button--secondary">Atrs rezims</button>
    </div>

    <canvas id="game-canvas" width="960" height="520"></canvas>
    <div id="game-status" class="feedback">Spied "Sakt speli", lai uzsaktu bezgaligo rezimu.</div>

    <div class="leaderboard-preview">
        <div class="panel__head panel__head--compact">
            <h2>Top 5 speletaji</h2>
            <a href="{{ route('leaderboard') }}">Skatit pilno leaderboard</a>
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
                    <strong>Vel nav rezultatu</strong>
                    <p>Pirmais rezultats var but tavejais.</p>
                </div>
            </div>
        @endif
    </div>
</section>
