import { $, setFeedback } from '/js/utils/dom.js';
import { postJson } from '/js/utils/http.js';
import { renderResults } from '/js/modules/favorites.js';

export function initRecipesModule(state) {
    const form = $('#recipe-search-form');
    const feedback = $('#search-feedback');

    if (!form) {
        return;
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (!state.routes.search) {
            setFeedback(feedback, 'Recepšu meklēšanas maršruts nav pieejams.', true);
            return;
        }

        setFeedback(feedback, 'Meklēju receptes...', false);

        const formData = new FormData(form);

        try {
            const data = await postJson(state.routes.search, {
                ingredients: formData.get('ingredients'),
                source: formData.get('source'),
                max_time: formData.get('max_time') || null,
                include_ai_help: formData.get('include_ai_help') === '1',
                include_partial: formData.get('include_partial') === '1',
            }, state.csrfToken);

            state.searchResults = data.recipes ?? [];
            setFeedback(feedback, data.message || 'Receptes atrastas.', false);
            renderResults();
        } catch (error) {
            state.searchResults = [];
            setFeedback(feedback, error.message, true);
            renderResults();
        }
    });
}
