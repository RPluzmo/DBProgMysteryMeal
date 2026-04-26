export const state = {
    favorites: Array.isArray(window.MYSTERY_MEAL?.favorites) ? [...window.MYSTERY_MEAL.favorites] : [],
    customRecipes: Array.isArray(window.MYSTERY_MEAL?.customRecipes) ? [...window.MYSTERY_MEAL.customRecipes] : [],
    leaderboard: Array.isArray(window.MYSTERY_MEAL?.leaderboard) ? [...window.MYSTERY_MEAL.leaderboard] : [],
    leaderboardByMode: window.MYSTERY_MEAL?.leaderboardByMode ?? {
        gradual: [],
        fast: [],
    },
    ingredientCatalog: Array.isArray(window.MYSTERY_MEAL?.ingredientCatalog) ? [...window.MYSTERY_MEAL.ingredientCatalog] : [],
    searchResults: [],
    config: window.MYSTERY_MEAL?.config ?? {
        apiEnabled: false,
        aiEnabled: false,
        aiLabel: 'MI asistents',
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
        currentMode: 'gradual',
        personalBest: 0,
        globalBest: 0,
        byMode: {
            gradual: {
                personalBest: 0,
                globalBest: 0,
            },
            fast: {
                personalBest: 0,
                globalBest: 0,
            },
        },
    },
};
