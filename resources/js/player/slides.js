export function initSlides(player, state) {
    const slides = [...player.querySelectorAll('[data-slide]')];
    const counter = player.querySelector('[data-counter]');
    const progress = player.querySelector('[data-progress]');
    const baseUrl = player.dataset.url;

    const show = (number) => {
        slides.forEach((slide) => {
            const isActive = Number(slide.dataset.slide) === number;

            if (!isActive && slide.classList.contains('is-active')) {
                stopEmbeds(slide);
            }

            slide.classList.toggle('is-active', isActive);
        });

        counter.textContent = `${pad(number)} / ${pad(state.total)}`;
        progress.style.width = `${(number / state.total) * 100}%`;
    };

    state.subscribe((number) => {
        show(number);
        history.replaceState(null, '', `${baseUrl}/${number}`);
    });

    show(state.current());
}

// A video keeps playing while hidden unless its frame is reloaded.
function stopEmbeds(slide) {
    slide.querySelectorAll('iframe').forEach((frame) => {
        frame.src = frame.getAttribute('src');
    });
}

function pad(number) {
    return String(number).padStart(2, '0');
}
