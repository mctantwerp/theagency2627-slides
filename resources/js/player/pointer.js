const swipeDistance = 50;

export function initPointer(stage, state) {
    let start = null;
    let swiped = false;

    stage.addEventListener('pointerdown', (event) => {
        swiped = false;
        const isSwipe = event.pointerType === 'touch' && !event.target.closest('input, [data-drawing-layer]');

        start = isSwipe ? { x: event.clientX, y: event.clientY } : null;
    });

    stage.addEventListener('pointerup', (event) => {
        if (!start) {
            return;
        }

        const horizontal = event.clientX - start.x;
        const vertical = event.clientY - start.y;
        start = null;

        if (Math.abs(horizontal) < swipeDistance || Math.abs(horizontal) < Math.abs(vertical)) {
            return;
        }

        swiped = true;

        if (horizontal < 0) {
            state.next();

            return;
        }

        state.previous();
    });

    stage.addEventListener('click', (event) => {
        if (swiped || event.target.closest('a, button, input, [data-drawing-layer]')) {
            return;
        }

        if (window.getSelection().toString() !== '') {
            return;
        }

        state.next();
    });
}
