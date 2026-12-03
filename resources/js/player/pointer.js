const swipeDistance = 50;

export function initPointer(stage, state) {
    let start = null;
    let swiped = false;

    stage.addEventListener('pointerdown', (event) => {
        swiped = false;
        start = event.pointerType === 'touch' ? { x: event.clientX, y: event.clientY } : null;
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
        if (swiped || event.target.closest('a, button')) {
            return;
        }

        if (window.getSelection().toString() !== '') {
            return;
        }

        state.next();
    });
}
