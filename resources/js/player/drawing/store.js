// Drawings live in memory only, so they disappear with the page.
export function createDrawingStore() {
    const slides = new Map();
    const listeners = [];

    const entry = (slide) => {
        if (!slides.has(slide)) {
            slides.set(slide, { shapes: [], history: [] });
        }

        return slides.get(slide);
    };

    const notify = (slide) => listeners.forEach((listener) => listener(slide));

    const commit = (slide, shapes) => {
        const drawing = entry(slide);

        drawing.history.push(drawing.shapes);
        drawing.shapes = shapes;
        notify(slide);
    };

    return {
        shapes: (slide) => entry(slide).shapes,
        commit,
        clear(slide) {
            if (entry(slide).shapes.length > 0) {
                commit(slide, []);
            }
        },
        undo(slide) {
            const drawing = entry(slide);

            if (drawing.history.length === 0) {
                return;
            }

            drawing.shapes = drawing.history.pop();
            notify(slide);
        },
        drawings: () => [...slides].filter(([, { shapes }]) => shapes.length > 0).map(([slide, { shapes }]) => [slide, shapes]),
        subscribe: (listener) => listeners.push(listener),
    };
}
