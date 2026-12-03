export function initToolbar(toolbar, settings, actions) {
    const tools = [...toolbar.querySelectorAll('[data-tool]')];
    const colors = [...toolbar.querySelectorAll('[data-color]')];

    const press = (buttons, active) => {
        buttons.forEach((button) => button.setAttribute('aria-pressed', String(button === active)));
    };

    tools.forEach((button) => {
        button.addEventListener('click', () => {
            settings.tool = button.dataset.tool;
            press(tools, button);
            actions.toolChanged();
        });
    });

    colors.forEach((button) => {
        button.addEventListener('click', () => {
            settings.color = getComputedStyle(button).backgroundColor;
            press(colors, button);
        });
    });

    toolbar.querySelectorAll('[data-drawing-action]').forEach((button) => {
        button.addEventListener('click', () => actions[button.dataset.drawingAction](button));
    });

    settings.tool = tools.find((button) => button.getAttribute('aria-pressed') === 'true').dataset.tool;
    settings.color = getComputedStyle(colors.find((button) => button.getAttribute('aria-pressed') === 'true')).backgroundColor;
}
