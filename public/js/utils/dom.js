export const $ = (selector) => document.querySelector(selector);

export function setFeedback(element, message, isError = false) {
    if (!element) {
        return;
    }

    element.textContent = message || '';
    element.classList.toggle('is-error', isError);
}

export function splitLines(value) {
    return String(value || '')
        .split('\n')
        .map((item) => item.trim())
        .filter(Boolean);
}
