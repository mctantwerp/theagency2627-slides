import { initDrawing } from './drawing/index';
import { initFullscreen } from './fullscreen';
import { initIdle } from './idle';
import { initKeyboard } from './keyboard';
import { initOverview } from './overview';
import { initPointer } from './pointer';
import { createSlideState } from './slide-state';
import { initSlides } from './slides';

export function initPlayer() {
    const player = document.querySelector('[data-player]');

    if (!player || Number(player.dataset.total) === 0) {
        return;
    }

    const state = createSlideState(Number(player.dataset.total), Number(player.dataset.number));
    const overview = initOverview(player, state);
    const toggleFullscreen = initFullscreen(player);
    initSlides(player, state);

    // After the slides, so the drawing follows the slide that just became visible.
    const drawing = initDrawing(player, state);
    const escape = () => (overview.isOpen() ? overview.close() : drawing.close());
    const buttons = {
        draw: drawing.toggle,
        previous: state.previous,
        next: state.next,
        overview: overview.toggle,
        fullscreen: toggleFullscreen,
    };

    initPointer(player.querySelector('[data-stage]'), state);
    initKeyboard(state, {
        toggleOverview: overview.toggle,
        escape,
        undo: drawing.undo,
        toggleDrawing: drawing.toggle,
        isOverviewOpen: overview.isOpen,
        toggleFullscreen,
    });
    initIdle(player);

    player.querySelectorAll('.player-toolbar [data-action]').forEach((button) => {
        button.addEventListener('click', () => buttons[button.dataset.action]());
    });
}
