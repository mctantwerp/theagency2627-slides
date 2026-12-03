import { exportSlide } from './export.js';
import { initGestures } from './gestures.js';
import { createDrawingStore } from './store.js';
import { createSurface } from './surface.js';
import { createTextInput } from './text-input.js';
import { initToolbar } from './toolbar.js';

export function initDrawing(player, state) {
    const stage = player.querySelector('[data-stage]');
    const canvas = player.querySelector('[data-drawing-layer]');
    const toolbar = player.querySelector('[data-drawing-toolbar]');
    const toggleButton = player.querySelector('[data-action="draw"]');
    const store = createDrawingStore();
    const settings = { tool: null, color: null };
    const textInput = createTextInput(stage, canvas);
    const laserListeners = [];
    let gestures = null;
    const surface = createSurface(stage, canvas, () => gestures?.redraw());

    gestures = initGestures({
        canvas,
        surface,
        store,
        textInput,
        settings,
        slide: state.current,
        onLaser: (point) => laserListeners.forEach((listener) => listener({ slide: state.current(), point })),
    });

    const isActive = () => !toolbar.hidden;

    const setActive = (active) => {
        textInput.finish();
        toolbar.hidden = !active;
        player.classList.toggle('is-drawing', active);
        toggleButton.setAttribute('aria-pressed', String(active));
        gestures.redraw();
    };

    const undo = () => store.undo(state.current());

    initToolbar(toolbar, settings, {
        toolChanged: () => {
            textInput.finish();
            canvas.dataset.cursor = settings.tool;
            gestures.redraw();
        },
        undo,
        clear: () => store.clear(state.current()),
        close: () => setActive(false),
        export: async (button) => {
            button.disabled = true;

            try {
                const frame = stage.querySelector('.player-slide.is-active .slide-frame');

                await exportSlide(frame, canvas, `${player.dataset.slug}-${state.current()}.png`);
            } finally {
                button.disabled = false;
            }
        },
    });

    state.subscribe(() => {
        gestures.abort();
        textInput.finish();
        surface.fit();
    });
    store.subscribe(() => gestures.redraw());
    surface.fit();

    return {
        isActive,
        toggle: () => setActive(!isActive()),
        close: () => setActive(false),
        undo,
        store,
        onLaser: (listener) => laserListeners.push(listener),
        showLaser: ({ slide, point }) => {
            if (slide === state.current()) {
                gestures.showLaser(point);
            }
        },
    };
}
