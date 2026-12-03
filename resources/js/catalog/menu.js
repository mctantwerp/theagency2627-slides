export function initMenu() {
    const button = document.querySelector('[data-menu-toggle]');

    if (!button) {
        return;
    }

    const sidebar = document.getElementById(button.getAttribute('aria-controls'));

    button.addEventListener('click', () => {
        const isOpen = sidebar.classList.toggle('is-open');

        button.setAttribute('aria-expanded', String(isOpen));
    });
}
