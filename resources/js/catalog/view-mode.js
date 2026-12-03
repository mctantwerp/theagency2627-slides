import { readPreference, savePreference } from '../utils/storage';

const modes = ['large', 'small', 'list'];

export function initViewMode() {
    const container = document.querySelector('[data-view]');

    if (!container) {
        return;
    }

    const buttons = document.querySelectorAll('[data-view-option]');

    const apply = (mode) => {
        container.dataset.view = mode;
        buttons.forEach((button) => {
            button.setAttribute('aria-pressed', String(button.dataset.viewOption === mode));
        });
    };

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            apply(button.dataset.viewOption);
            savePreference('view', button.dataset.viewOption);
        });
    });

    const stored = readPreference('view');

    if (modes.includes(stored)) {
        apply(stored);
    }
}
