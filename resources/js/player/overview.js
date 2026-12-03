export function initOverview(player, state) {
    const overview = player.querySelector('[data-overview]');
    const grid = player.querySelector('[data-overview-grid]');
    const toggleButton = player.querySelector('[data-action="overview"]');

    const isOpen = () => !overview.hidden;

    const markCurrent = () => {
        grid.querySelectorAll('button').forEach((button) => {
            button.setAttribute('aria-current', String(Number(button.dataset.number) === state.current()));
        });
    };

    const close = () => {
        if (!isOpen()) {
            return;
        }

        overview.hidden = true;
        toggleButton.focus();
    };

    const open = () => {
        if (grid.childElementCount === 0) {
            player.querySelectorAll('[data-slide]').forEach((slide) => grid.append(thumbnail(slide)));
        }

        overview.hidden = false;
        markCurrent();
        grid.querySelector('[aria-current="true"]').focus();
    };

    grid.addEventListener('click', (event) => {
        const button = event.target.closest('button');

        if (!button) {
            return;
        }

        state.go(Number(button.dataset.number));
        close();
    });

    return { isOpen, close, toggle: () => (isOpen() ? close() : open()) };
}

function thumbnail(slide) {
    const number = slide.dataset.slide;
    const button = document.createElement('button');
    const preview = slide.querySelector('.slide-frame').cloneNode(true);
    const label = document.createElement('span');

    preview.inert = true;
    preview.querySelectorAll('iframe').forEach((frame) => frame.remove());
    label.textContent = number.padStart(2, '0');

    button.type = 'button';
    button.className = 'player-thumbnail';
    button.dataset.number = number;
    button.setAttribute('aria-label', `Ga naar slide ${number}`);
    button.append(preview, label);

    return button;
}
