export function initHelp(player) {
    const dialog = player.querySelector('[data-help]');

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog || event.target.closest('[data-help-close]')) {
            dialog.close();
        }
    });

    return () => (dialog.open ? dialog.close() : dialog.showModal());
}
