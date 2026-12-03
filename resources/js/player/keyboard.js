export function initKeyboard(state, actions) {
    const keys = {
        ArrowRight: state.next,
        ArrowDown: state.next,
        PageDown: state.next,
        ' ': state.next,
        ArrowLeft: state.previous,
        ArrowUp: state.previous,
        PageUp: state.previous,
        Home: state.first,
        End: state.last,
        g: actions.toggleOverview,
        G: actions.toggleOverview,
        f: actions.toggleFullscreen,
        F: actions.toggleFullscreen,
        d: actions.toggleDrawing,
        D: actions.toggleDrawing,
        s: actions.present,
        S: actions.present,
        '?': actions.help,
        Escape: actions.escape,
    };

    document.addEventListener('keydown', (event) => {
        // An open dialog handles its own keys.
        if (event.target.closest('input, textarea, select, dialog')) {
            return;
        }

        if ((event.metaKey || event.ctrlKey) && event.key === 'z') {
            event.preventDefault();
            actions.undo();

            return;
        }

        if (event.metaKey || event.ctrlKey || event.altKey) {
            return;
        }

        // Space and Enter belong to a focused control.
        if (event.key === ' ' && event.target.closest('a, button')) {
            return;
        }

        const action = keys[event.key];

        if (!action) {
            return;
        }

        if (actions.isOverviewOpen() && !['g', 'G', 'Escape'].includes(event.key)) {
            return;
        }

        event.preventDefault();
        action();
    });
}
