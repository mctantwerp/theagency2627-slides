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
    const buttons = {
        previous: state.previous,
        next: state.next,
        overview: overview.toggle,
        fullscreen: toggleFullscreen,
    };

    initSlides(player, state);
    initPointer(player.querySelector('[data-stage]'), state);
    initKeyboard(state, {
        toggleOverview: overview.toggle,
        closeOverview: overview.close,
        isOverviewOpen: overview.isOpen,
        toggleFullscreen,
    });
    initIdle(player);

    player.querySelectorAll('[data-action]').forEach((button) => {
        button.addEventListener('click', () => buttons[button.dataset.action]());
    });
}
