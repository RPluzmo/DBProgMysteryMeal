import { $, setFeedback, splitLines } from '/js/utils/dom.js';
import { postJson } from '/js/utils/http.js';
import { renderCustomRecipes } from '/js/modules/favorites.js';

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
            const data = await postJson(state.routes.storeCustomRecipe, {
                title: formData.get('title'),
                description: formData.get('description'),
                cook_minutes: Number(formData.get('cook_minutes')),
                difficulty: formData.get('difficulty'),
                image_url: formData.get('image_url') || null,
                ingredients: splitLines(formData.get('ingredients')),
                steps: splitLines(formData.get('steps')),
                tips: splitLines(formData.get('tips')),
            }, state.csrfToken);

            state.customRecipes.unshift(data.recipe);
            form.reset();
            setFeedback(feedback, data.message || 'Recepte saglabāta.', false);
            renderCustomRecipes();
        } catch (error) {
            setFeedback(feedback, error.message, true);
        }
    });
}
