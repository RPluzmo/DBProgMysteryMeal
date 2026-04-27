import { $, setFeedback } from '/js/utils/dom.js';
import { postJson } from '/js/utils/http.js';
import { escapeHtml } from '/js/utils/format.js';

let stateRef = null;

function isFavorite(recipeKey) {
    return stateRef.favorites.some((recipe) => recipe.key === recipeKey);
}

function findRecipeByKey(recipeKey) {
    return [...stateRef.searchResults, ...stateRef.customRecipes, ...stateRef.favorites]
        .find((recipe) => recipe.key === recipeKey);
}

function renderRecipeCard(recipe, compact = false) {
    const favoriteActive = isFavorite(recipe.key);
    const media = recipe.image
        ? `<img src="${escapeHtml(recipe.image)}" alt="${escapeHtml(recipe.title)}">`
        : `<div class="recipe-card__placeholder">${recipe.source === 'ai' ? 'AI' : 'RECIPE'}</div>`;

    const renderList = (items, limit = null) => (limit === null ? items : items.slice(0, limit))
        .map((item) => `<li>${escapeHtml(item)}</li>`)
        .join('');

    return `
        <article class="recipe-card">
            <div class="recipe-card__media">${media}</div>
            <div class="recipe-card__body">
                <h3 class="recipe-card__title">${escapeHtml(recipe.title)}</h3>

                <div class="badge-list">
                    <span class="badge">${escapeHtml(String(recipe.source).toUpperCase())}</span>
                    <span class="badge badge--soft">Match ${Number(recipe.match_percent ?? 0)}%</span>
                    ${recipe.cook_time ? `<span class="badge badge--soft">${Number(recipe.cook_time)} min</span>` : ''}
                    ${recipe.author ? `<span class="badge badge--soft">Autors: ${escapeHtml(recipe.author)}</span>` : ''}
                </div>

                ${recipe.summary ? `<p class="recipe-card__summary">${escapeHtml(recipe.summary)}</p>` : ''}

                ${(recipe.available_ingredients ?? []).length ? `
                    <div>
                        <strong>Pieejams:</strong>
                        <ul class="recipe-list">${renderList(recipe.available_ingredients, compact ? 3 : 6)}</ul>
                    </div>
                ` : ''}

                ${(recipe.missing_ingredients ?? []).length ? `
                    <div>
                        <strong>Trūkst:</strong>
                        <ul class="recipe-list">${renderList(recipe.missing_ingredients, compact ? 3 : 6)}</ul>
                    </div>
                ` : ''}

                ${(recipe.instructions ?? []).length ? `
                    <div>
                        <strong>Soļi:</strong>
                        <ul class="recipe-list">${renderList(recipe.instructions)}</ul>
                    </div>
                ` : ''}

                ${(recipe.tips ?? []).length ? `
                    <div>
                        <strong>Padomi:</strong>
                        <ul class="recipe-list">${renderList(recipe.tips, compact ? 2 : 3)}</ul>
                    </div>
                ` : ''}

                ${recipe.serving_hint ? `<p class="recipe-card__summary"><strong>Pasniegšana:</strong> ${escapeHtml(recipe.serving_hint)}</p>` : ''}

                <div class="recipe-actions">
                    ${
                        stateRef.auth.isLoggedIn
                            ? `
                                <button
                                    type="button"
                                    class="button button--secondary favorite-btn ${favoriteActive ? 'is-active' : ''}"
                                    data-action="toggle-favorite"
                                    data-recipe-key="${escapeHtml(recipe.key)}"
                                >
                                    ${favoriteActive ? 'Nonemt no favoritiem' : 'Pievienot favorītiem'}
                                </button>
                            `
                            : '<span class="helper-text">Ielogojies, lai saglabātu favorītos.</span>'
                    }

                    ${recipe.can_edit && recipe.edit_url ? `
                        <a class="button button--secondary" href="${escapeHtml(recipe.edit_url)}">Rediģēt</a>
                    ` : ''}

                    ${recipe.source_url ? `
                        <a class="button button--secondary" href="${escapeHtml(recipe.source_url)}" target="_blank" rel="noreferrer">
                            Atvērt avotu
                        </a>
                    ` : ''}
                </div>
            </div>
        </article>
    `;
}

function renderGrid(element, items, emptyTitle, emptyText, compact = false) {
    if (!element) {
        return;
    }

    if (!items.length) {
        element.innerHTML = `
            <div class="empty-state">
                <div>
                    <strong>${emptyTitle}</strong>
                    <p>${emptyText}</p>
                </div>
            </div>
        `;
        return;
    }

    element.innerHTML = items.map((recipe) => renderRecipeCard(recipe, compact)).join('');
}

export function renderFavorites() {
    renderGrid($('#favorites-list'), stateRef.favorites, 'Favorīti ir tukši', 'Pievieno receptes savam sarakstam.', true);
}

export function renderResults() {
    renderGrid($('#results-grid'), stateRef.searchResults, 'Vēl nav rezultātu', 'Ievadi produktus un nospied "Meklēt receptes".');
}

export function renderCustomRecipes() {
    renderGrid($('#custom-recipes-list'), stateRef.customRecipes, 'Nav lietotāju recepšu', 'Pievieno savu pirmo recepti.', true);
}

async function toggleFavorite(recipeKey) {
    const recipe = findRecipeByKey(recipeKey);

    if (!recipe || !stateRef.routes.toggleFavorite) {
        return;
    }

    const data = await postJson(stateRef.routes.toggleFavorite, { recipe }, stateRef.csrfToken);

    if (data.status === 'added') {
        if (!isFavorite(recipe.key)) {
            stateRef.favorites.unshift({ ...recipe, is_favorite: true });
        }
    } else {
        stateRef.favorites = stateRef.favorites.filter((item) => item.key !== recipe.key);
    }

    renderFavorites();
    renderResults();
    renderCustomRecipes();
}

export function initFavoritesModule(state) {
    stateRef = state;

    renderFavorites();
    renderResults();
    renderCustomRecipes();

    document.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-action="toggle-favorite"]');

        if (!button) {
            return;
        }

        if (!stateRef.routes.toggleFavorite) {
            setFeedback($('#search-feedback'), 'Lai pievienotu favorītiem, nepieciešams ielogoties.', true);
            return;
        }

        try {
            await toggleFavorite(button.dataset.recipeKey);
        } catch (error) {
            setFeedback($('#search-feedback'), error.message, true);
        }
    });
}
