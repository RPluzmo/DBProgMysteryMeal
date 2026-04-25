export const state = {
    favorites: Array.isArray(window.MYSTERY_MEAL?.favorites) ? [...window.MYSTERY_MEAL.favorites] : [],
    customRecipes: Array.isArray(window.MYSTERY_MEAL?.customRecipes) ? [...window.MYSTERY_MEAL.customRecipes] : [],
    leaderboard: Array.isArray(window.MYSTERY_MEAL?.leaderboard) ? [...window.MYSTERY_MEAL.leaderboard] : [],
    searchResults: [],
    config: window.MYSTERY_MEAL?.config ?? {
        apiEnabled: false,
        aiEnabled: false,
        aiLabel: 'AI asistents',
    },
    auth: window.MYSTERY_MEAL?.auth ?? {
        isLoggedIn: false,
        isAdmin: false,
        userName: null,
    },
    routes: window.MYSTERY_MEAL?.routes ?? {
        search: null,
        toggleFavorite: null,
        storeCustomRecipe: null,
        storeGameScore: null,
    },
    csrfToken: window.MYSTERY_MEAL?.csrfToken ?? '',
    scores: window.MYSTERY_MEAL?.scores ?? {
        personalBest: 0,
        globalBest: 0,
    },
};
