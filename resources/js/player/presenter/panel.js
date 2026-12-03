import { copySlide } from '../preview';

export function initPanel(player, state) {
    const next = player.querySelector('[data-next]');
    const notes = [...player.querySelectorAll('[data-note]')];

    const show = (number) => {
        const upcoming = player.querySelector(`[data-slide="${number + 1}"]`);

        next.replaceChildren(upcoming ? copySlide(upcoming) : 'Dit is de laatste slide.');
        notes.forEach((note) => {
            note.hidden = Number(note.dataset.note) !== number;
        });
    };

    state.subscribe(show);
    show(state.current());
}
