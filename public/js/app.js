import { state } from '/js/state.js';
import { initRecipesModule } from '/js/modules/recipes.js';
import { initCustomRecipesModule } from '/js/modules/custom-recipes.js';
import { initFavoritesModule } from '/js/modules/favorites.js';
import { initGameModule } from '/js/modules/game.js';

document.addEventListener('DOMContentLoaded', () => {
    initFavoritesModule(state);
    initRecipesModule(state);
    initCustomRecipesModule(state);
    initGameModule(state);
});
