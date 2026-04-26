@php
    $modeLabels = [
        'gradual' => 'Pakapenisks rezims',
        'fast' => 'Atrais rezims',
    ];
    $leaderboardByMode = $appData['leaderboardByMode'] ?? [
        'gradual' => [],
        'fast' => [],
    ];
@endphp

<section class="panel" id="game">
    <div class="panel__head">
        <h2>Minigame</h2>
        <p>Ķer tikai ēdienu. Ja noķersi svešķermeni, spēle beigsies.</p>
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
            <span>Tavs rekords <strong><span id="game-mode-label-personal">Pakāpenisks režims</span></strong></span>
            <strong id="personal-best">{{ $appData['scores']['personalBest'] }}</strong>
        </div>

        <div class="stat-box">
            <span>Globālais rekords <strong><span id="game-mode-label-global">Pakāpenisks režims</span></strong></span>
            <strong id="global-best">{{ $appData['scores']['globalBest'] }}</strong>
        </div>
    </div>

    <div class="game-toolbar">
        <button id="game-start-btn" type="button" class="button button--primary">Sākt spēli</button>
        <span class="game-toolbar__hint">Bīdi "GROZU" ar peli vai tastaturas A / D pogām</span>
    </div>

    <div class="game-mode-switch" id="game-mode-switch">
        <button id="game-mode-gradual" type="button" class="button button--secondary is-active">Pakāpenisks ātrums</button>
        <button id="game-mode-fast" type="button" class="button button--secondary">Ātrais režīms</button>
    </div>

    <canvas id="game-canvas" width="960" height="520"></canvas>
    <div id="game-status" class="feedback"></div>

    <div class="leaderboard-preview">
        <div class="panel__head panel__head--compact">
            <h2>Top rezultati</h2>
        </div>

        <div class="leaderboard-split">
            @foreach ($modeLabels as $modeKey => $modeLabel)
                <article class="leaderboard-mode-box">
                    <h3>{{ $modeLabel }}</h3>

                    @if (count($leaderboardByMode[$modeKey] ?? []) > 0)
                        <div class="leaderboard-list">
                            @foreach ($leaderboardByMode[$modeKey] as $entry)
                                <div class="leaderboard-item">
                                    <strong>{{ $entry['name'] }}</strong>
                                    <span>{{ $entry['score'] }} punkti</span>
                                    <span>{{ $entry['survival_seconds'] }} s</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state empty-state--compact">
                            <div>
                                <strong>Vēl nav rezultātu</strong>
                            </div>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>

