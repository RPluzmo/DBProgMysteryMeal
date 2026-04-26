import { $, setFeedback } from '/js/utils/dom.js';
import { postJson } from '/js/utils/http.js';
import { renderResults } from '/js/modules/favorites.js';

export function initRecipesModule(state) {
    const form = $('#recipe-search-form');
    const feedback = $('#search-feedback');
    const ingredientsField = $('#ingredients');

    const pickerModal = $('#ingredient-picker-modal');
    const pickerOpenButton = $('#ingredient-picker-open');
    const pickerCloseButtons = document.querySelectorAll('[data-action="ingredient-picker-close"]');
    const pickerApplyButton = $('#ingredient-picker-apply');
    const pickerClearButton = $('#ingredient-picker-clear');
    const selectedCountElement = $('#ingredient-picker-selected-count');
    const ingredientButtons = Array.from(document.querySelectorAll('[data-action="ingredient-select"]'));
    const selectedIngredients = new Map();
    const ingredientLookup = ingredientButtons.map((button) => ({
        button,
        normalized: normalizeToken(button.dataset.normalized ?? ''),
        label: normalizeToken(button.dataset.value ?? ''),
    }));

    if (!form) {
        return;
    }

    function normalizeToken(value) {
        return String(value ?? '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9\s]/g, ' ')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function splitIngredients(value) {
        return String(value ?? '')
            .split(/[,;\n]+/)
            .map((item) => item.trim())
            .filter(Boolean);
    }

    function updateSelectedCount() {
        if (selectedCountElement) {
            selectedCountElement.textContent = String(selectedIngredients.size);
        }
    }

    function refreshSelectedButtons() {
        ingredientButtons.forEach((button) => {
            const normalized = button.dataset.normalized ?? '';
            button.classList.toggle('is-selected', selectedIngredients.has(normalized));
        });

        updateSelectedCount();
    }

    function syncSelectionFromField() {
        if (!ingredientsField) {
            return;
        }

        selectedIngredients.clear();

        const tokens = splitIngredients(ingredientsField.value);

        for (const token of tokens) {
            const normalizedToken = normalizeToken(token);
            const match = ingredientLookup.find((item) => item.normalized === normalizedToken || item.label === normalizedToken);

            if (match) {
                selectedIngredients.set(match.button.dataset.normalized ?? '', match.button.dataset.value ?? '');
            }
        }

        refreshSelectedButtons();
    }

    function openPicker() {
        if (!pickerModal) {
            return;
        }

        syncSelectionFromField();
        pickerModal.hidden = false;
        document.body.style.overflow = 'hidden';
    }

    function closePicker() {
        if (!pickerModal) {
            return;
        }

        pickerModal.hidden = true;
        document.body.style.overflow = '';
    }

    function toggleIngredient(button) {
        const normalized = button.dataset.normalized ?? '';
        const label = button.dataset.value ?? '';

        if (!normalized || !label) {
            return;
        }

        if (selectedIngredients.has(normalized)) {
            selectedIngredients.delete(normalized);
        } else {
            selectedIngredients.set(normalized, label);
        }

        refreshSelectedButtons();
    }

    function applySelectedIngredients() {
        if (!ingredientsField) {
            return;
        }

        const merged = new Map();

        for (const token of splitIngredients(ingredientsField.value)) {
            const normalizedToken = normalizeToken(token);
            const match = ingredientLookup.find((item) => item.normalized === normalizedToken || item.label === normalizedToken);
            const key = match?.button.dataset.normalized ?? normalizedToken;

            merged.set(key, token);
        }

        for (const [normalized, label] of selectedIngredients.entries()) {
            merged.set(normalizeToken(normalized), label);
        }

        ingredientsField.value = Array.from(merged.values())
            .filter(Boolean)
            .join(', ');

        setFeedback(feedback, `${selectedIngredients.size} sastāvdaļas pievienotas meklēšanas lodziņam.`, false);
    }

    pickerOpenButton?.addEventListener('click', openPicker);

    pickerCloseButtons.forEach((button) => {
        button.addEventListener('click', closePicker);
    });

    pickerClearButton?.addEventListener('click', () => {
        selectedIngredients.clear();
        refreshSelectedButtons();
    });

    pickerApplyButton?.addEventListener('click', () => {
        applySelectedIngredients();
        closePicker();
    });

    pickerModal?.addEventListener('click', (event) => {
        const target = event.target.closest('[data-action="ingredient-select"]');

        if (target) {
            toggleIngredient(target);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && pickerModal && !pickerModal.hidden) {
            closePicker();
        }
    });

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
