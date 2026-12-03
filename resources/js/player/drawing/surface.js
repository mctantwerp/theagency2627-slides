import { space } from './render.js';

// Keeps the canvas exactly on top of the visible slide.
export function createSurface(stage, canvas, onResize) {
    const fit = () => {
        const frame = stage.querySelector('.player-slide.is-active .slide-frame');
        const slide = frame.getBoundingClientRect();
        const outer = stage.getBoundingClientRect();
        const ratio = window.devicePixelRatio || 1;

        Object.assign(canvas.style, {
            left: `${slide.left - outer.left}px`,
            top: `${slide.top - outer.top}px`,
            width: `${slide.width}px`,
            height: `${slide.height}px`,
        });
        canvas.width = Math.round(slide.width * ratio);
        canvas.height = Math.round(slide.height * ratio);
        onResize();
    };

    new ResizeObserver(fit).observe(stage);

    return {
        fit,
        point(event) {
            const box = canvas.getBoundingClientRect();

            return {
                x: ((event.clientX - box.left) / box.width) * space.width,
                y: ((event.clientY - box.top) / box.height) * space.height,
            };
        },
    };
}
