import { $, setFeedback } from '/js/utils/dom.js';
import { renderCustomRecipes } from '/js/modules/favorites.js';

async function postFormData(url, formData, csrfToken) {
    if (!url) {
        throw new Error('Maršruts nav pieejams.');
    }

    const response = await fetch(url, {
        method: 'POST',
        headers: {
            Accept: 'application/json',
            'X-CSRF-TOKEN': csrfToken,
        },
        body: formData,
    });

    const data = await response.json().catch(() => ({}));

    if (!response.ok) {
        throw new Error(data.message || 'Pieprasījuma kļūda.');
    }

    return data;
}

export function initCustomRecipesModule(state) {
    const form = $('#custom-recipe-form');
    const feedback = $('#custom-feedback');

    if (!form) {
        return;
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (!state.routes.storeCustomRecipe) {
            setFeedback(feedback, 'Lai saglabātu recepti, nepieciešams ielogoties.', true);
            return;
        }

        setFeedback(feedback, 'Saglabāju recepti...', false);

        const formData = new FormData(form);

        try {
            const data = await postFormData(state.routes.storeCustomRecipe, formData, state.csrfToken);
            state.customRecipes.unshift(data.recipe);
            form.reset();
            setFeedback(feedback, data.message || 'Recepte saglabāta.', false);
            renderCustomRecipes();
        } catch (error) {
            setFeedback(feedback, error.message, true);
        }
    });
}
