import { $ } from '/js/utils/dom.js';
import { postJson } from '/js/utils/http.js';

export function initGameModule(state) {
    const canvas = $('#game-canvas');
    const startButton = $('#game-start-btn');
    const gradualModeButton = $('#game-mode-gradual');
    const fastModeButton = $('#game-mode-fast');
    const status = $('#game-status');
    const scoreElement = $('#game-score');
    const timeElement = $('#game-time');
    const personalBestElement = $('#personal-best');
    const globalBestElement = $('#global-best');
    const personalModeLabel = $('#game-mode-label-personal');
    const globalModeLabel = $('#game-mode-label-global');

    if (!canvas || !startButton) {
        return;
    }

    const ctx = canvas.getContext('2d');
    const modeLabels = {
        gradual: 'Pakāpenisks režīms',
        fast: 'Ātrais režīms',
    };

    const game = {
        running: false,
        frameId: null,
        width: canvas.width,
        height: canvas.height,
        items: [],
        score: 0,
        survivalMs: 0,
        spawnTimer: 0,
        elapsedSinceStart: 0,
        mode: state.scores?.currentMode === 'fast' ? 'fast' : 'gradual',
        basket: {
            x: 420,
            y: 450,
            width: 120,
            height: 30,
            speed: 540,
        },
        keys: {
            left: false,
            right: false,
        },
        foods: ['🍎', '🍌', '🍅', '🍕', '🍺', '🥪', '🍊', '🧇', '🍉'],
        hazards: ['🏀', '🔪', '💣', '🪩', '🧨', '🧪'],
    };

    function getModeScore(mode) {
        const byMode = state.scores?.byMode ?? {};
        return byMode[mode] ?? {
            personalBest: 0,
            globalBest: 0,
        };
    }

    function refreshModeBestStats(mode) {
        const selectedMode = mode === 'fast' ? 'fast' : 'gradual';
        const modeScore = getModeScore(selectedMode);

        state.scores.currentMode = selectedMode;
        state.scores.personalBest = Number(modeScore.personalBest ?? 0);
        state.scores.globalBest = Number(modeScore.globalBest ?? 0);

        personalBestElement.textContent = String(state.scores.personalBest);
        globalBestElement.textContent = String(state.scores.globalBest);

        if (personalModeLabel) {
            personalModeLabel.textContent = modeLabels[selectedMode];
        }

        if (globalModeLabel) {
            globalModeLabel.textContent = modeLabels[selectedMode];
        }
    }

    function updateModeButtons() {
        if (gradualModeButton) {
            gradualModeButton.classList.toggle('is-active', game.mode === 'gradual');
        }

        if (fastModeButton) {
            fastModeButton.classList.toggle('is-active', game.mode === 'fast');
        }
    }

    function setMode(mode) {
        if (game.running) {
            status.textContent = 'SPēles ātrumu var mainit, kad spēle ir apturēta.';
            return;
        }

        game.mode = mode === 'fast' ? 'fast' : 'gradual';
        updateModeButtons();
        refreshModeBestStats(game.mode);

        status.textContent = game.mode === 'fast'
            ? 'Ātrais režīms.'
            : 'Pakāpenisks režīms.';
    }

    function updateStats() {
        scoreElement.textContent = String(game.score);
        timeElement.textContent = `${Math.floor(game.survivalMs / 1000)}s`;
    }

    function resetGame() {
        game.items = [];
        game.score = 0;
        game.survivalMs = 0;
        game.spawnTimer = 0;
        game.elapsedSinceStart = 0;
        game.basket.x = (game.width - game.basket.width) / 2;
        updateStats();
    }

    function spawnItem() {
        const isFood = Math.random() < 0.74;
        const speed = game.mode === 'fast'
            ? (560 + Math.random() * 170)
            : (110 + Math.random() * 90) * (1 + game.elapsedSinceStart / 18000);

        game.items.push({
            x: Math.random() * (game.width - 60) + 30,
            y: -30,
            size: 28 + Math.random() * 16,
            speed,
            kind: isFood ? 'food' : 'hazard',
            symbol: isFood
                ? game.foods[Math.floor(Math.random() * game.foods.length)]
                : game.hazards[Math.floor(Math.random() * game.hazards.length)],
        });
    }

    function drawCloud(x, y, size) {
        ctx.save();
        ctx.fillStyle = 'rgba(255,255,255,0.82)';
        ctx.beginPath();
        ctx.arc(x, y, size * 0.36, 0, Math.PI * 2);
        ctx.arc(x + size * 0.34, y - 10, size * 0.28, 0, Math.PI * 2);
        ctx.arc(x + size * 0.62, y, size * 0.38, 0, Math.PI * 2);
        ctx.fill();
        ctx.restore();
    }

    function drawRoundedRect(x, y, width, height, radius) {
        ctx.beginPath();
        ctx.moveTo(x + radius, y);
        ctx.arcTo(x + width, y, x + width, y + height, radius);
        ctx.arcTo(x + width, y + height, x, y + height, radius);
        ctx.arcTo(x, y + height, x, y, radius);
        ctx.arcTo(x, y, x + width, y, radius);
        ctx.fill();
    }

    function draw() {
        ctx.clearRect(0, 0, game.width, game.height);

        const sky = ctx.createLinearGradient(0, 0, 0, game.height);
        sky.addColorStop(0, '#d8c7ff');
        sky.addColorStop(0.5, '#f4f0ff');
        sky.addColorStop(1, '#e3d5ff');
        ctx.fillStyle = sky;
        ctx.fillRect(0, 0, game.width, game.height);

        drawCloud(100, 90, 70);
        drawCloud(280, 60, 52);
        drawCloud(690, 110, 64);
        drawCloud(850, 70, 48);

        ctx.fillStyle = '#ceb8ff';
        ctx.fillRect(0, game.height - 44, game.width, 44);

        ctx.fillStyle = '#6d3de2';
        drawRoundedRect(game.basket.x, game.basket.y, game.basket.width, game.basket.height, 16);

        ctx.font = '14px Arial';
        ctx.fillStyle = '#ffffff';
        ctx.textAlign = 'left';
        ctx.fillText('GROZS', game.basket.x + 26, game.basket.y + 19);

        for (const item of game.items) {
            ctx.font = `${item.size}px "Apple Color Emoji", "Segoe UI Emoji", sans-serif`;
            ctx.textAlign = 'center';
            ctx.fillText(item.symbol, item.x, item.y);
        }
    }

    async function finishGame(reason) {
        game.running = false;

        if (game.frameId) {
            cancelAnimationFrame(game.frameId);
            game.frameId = null;
        }

        status.textContent = reason;

        if (!state.routes.storeGameScore) {
            return;
        }

        try {
            const data = await postJson(state.routes.storeGameScore, {
                score: game.score,
                survival_seconds: Math.floor(game.survivalMs / 1000),
                mode: game.mode,
            }, state.csrfToken);

            const nextPersonalByMode = data.personal_best_by_mode ?? {};
            const nextGlobalByMode = data.global_best_by_mode ?? {};

            state.scores.byMode = {
                gradual: {
                    personalBest: Number(nextPersonalByMode.gradual ?? getModeScore('gradual').personalBest ?? 0),
                    globalBest: Number(nextGlobalByMode.gradual ?? getModeScore('gradual').globalBest ?? 0),
                },
                fast: {
                    personalBest: Number(nextPersonalByMode.fast ?? getModeScore('fast').personalBest ?? 0),
                    globalBest: Number(nextGlobalByMode.fast ?? getModeScore('fast').globalBest ?? 0),
                },
            };

            refreshModeBestStats(game.mode);
        } catch {
            status.textContent = `${reason} Rezultātu neizdevās saglabāt.`;
        }
    }

    function update(delta) {
        game.elapsedSinceStart += delta * 1000;
        game.survivalMs += delta * 1000;
        game.spawnTimer += delta;

        if (game.keys.left) {
            game.basket.x -= game.basket.speed * delta;
        }

        if (game.keys.right) {
            game.basket.x += game.basket.speed * delta;
        }

        game.basket.x = Math.max(0, Math.min(game.width - game.basket.width, game.basket.x));

        const spawnInterval = game.mode === 'fast'
            ? 0.10
            : Math.max(0.28, 0.9 - game.elapsedSinceStart / 45000);

        if (game.spawnTimer >= spawnInterval) {
            game.spawnTimer = 0;
            spawnItem();
        }

        for (const item of game.items) {
            item.y += item.speed * delta;
        }

        game.items = game.items.filter((item) => {
            const basketTop = game.basket.y;
            const basketBottom = game.basket.y + game.basket.height;
            const basketLeft = game.basket.x;
            const basketRight = game.basket.x + game.basket.width;

            const itemLeft = item.x - item.size / 2;
            const itemRight = item.x + item.size / 2;
            const itemTop = item.y - item.size / 2;
            const itemBottom = item.y + item.size / 2;

            const collision =
                itemRight >= basketLeft &&
                itemLeft <= basketRight &&
                itemBottom >= basketTop &&
                itemTop <= basketBottom;

            if (!collision) {
                return item.y < game.height + 40;
            }

            if (item.kind === 'food') {
                game.score += 1;
                updateStats();
                return false;
            }

            finishGame(`Spēle beigusies. Tu noķēri svešķermeni: ${item.symbol}`);
            return false;
        });

        updateStats();
    }

    function startGame() {
        if (game.running) {
            return;
        }

        resetGame();
        game.running = true;
        status.textContent = game.mode === 'fast'
            ? 'Spēle sākta ātrajā režīmā. Veiksmi!'
            : 'Spēle sākta pakāpeniskajā režīmā. Veiksmi!';

        let previousTime = performance.now();

        function loop(now) {
            if (!game.running) {
                return;
            }

            const delta = (now - previousTime) / 1000;
            previousTime = now;

            update(delta);
            draw();

            game.frameId = requestAnimationFrame(loop);
        }

        game.frameId = requestAnimationFrame(loop);
    }

    startButton.addEventListener('click', startGame);
    gradualModeButton?.addEventListener('click', () => setMode('gradual'));
    fastModeButton?.addEventListener('click', () => setMode('fast'));

    window.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft' || event.key.toLowerCase() === 'a') {
            game.keys.left = true;
        }

        if (event.key === 'ArrowRight' || event.key.toLowerCase() === 'd') {
            game.keys.right = true;
        }
    });

    window.addEventListener('keyup', (event) => {
        if (event.key === 'ArrowLeft' || event.key.toLowerCase() === 'a') {
            game.keys.left = false;
        }

        if (event.key === 'ArrowRight' || event.key.toLowerCase() === 'd') {
            game.keys.right = false;
        }
    });

    canvas.addEventListener('mousemove', (event) => {
        const rect = canvas.getBoundingClientRect();
        const scaleX = game.width / rect.width;
        const mouseX = (event.clientX - rect.left) * scaleX;

        game.basket.x = Math.max(0, Math.min(game.width - game.basket.width, mouseX - game.basket.width / 2));
    });

    updateModeButtons();
    refreshModeBestStats(game.mode);
    draw();
}

