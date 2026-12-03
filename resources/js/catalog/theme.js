import { savePreference } from '../utils/storage';

export function initThemeToggle() {
    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const isDark = document.documentElement.classList.toggle('dark');

            savePreference('theme', isDark ? 'dark' : 'light');
        });
    });
}
