import { initDrawing } from './drawing/index';
import { initFullscreen } from './fullscreen';
import { initHelp } from './help';
import { initIdle } from './idle';
import { initKeyboard } from './keyboard';
import { initOverview } from './overview';
import { initPointer } from './pointer';
import { initClock } from './presenter/clock';
import { initPanel } from './presenter/panel';
import { createSlideState } from './slide-state';
import { initSlides } from './slides';
import { initSync } from './sync';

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
    const isPresenter = player.hasAttribute('data-presenter');
    const present = () => openPresenter(player, state);
    const help = initHelp(player);
    const buttons = {
        present,
        help,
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
        present,
        help,
    });

    if (isPresenter) {
        initPanel(player, state);
        initClock(player);
    } else {
        initIdle(player);
    }

    if ('BroadcastChannel' in window) {
        const channel = new BroadcastChannel(`slides:${player.dataset.slug}`);
        const sync = initSync(channel, { state, store: drawing.store, showLaser: drawing.showLaser, isPresenter });

        drawing.onLaser(sync.sendLaser);
    }

    player.querySelectorAll('.player-bar [data-action]').forEach((button) => {
        button.addEventListener('click', () => buttons[button.dataset.action]());
    });
}

function openPresenter(player, state) {
    const url = player.dataset.presenterUrl;

    if (!url) {
        return;
    }

    window.open(`${url}/${state.current()}`, `presenter-${player.dataset.slug}`, 'popup,width=1280,height=800');
}
