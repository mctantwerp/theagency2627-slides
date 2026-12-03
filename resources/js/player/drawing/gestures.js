import { findShape, isDot, translate } from './geometry.js';
import { drawLaser, render } from './render.js';

export function initGestures({ canvas, surface, store, textInput, settings, slide, onLaser }) {
    const context = canvas.getContext('2d');
    let gesture = null;

    const redraw = (shapes = store.shapes(slide())) => render(context, shapes);

    const starters = {
        pen: (start) => {
            const shape = { type: 'pen', color: settings.color, points: [start] };

            return {
                move: (point) => {
                    shape.points.push(point);
                    redraw([...store.shapes(slide()), shape]);
                },
                end: () => store.commit(slide(), [...store.shapes(slide()), shape]),
            };
        },
        eraser: (start) => {
            const before = store.shapes(slide());
            let remaining = before;
            const erase = (point) => {
                const found = findShape(remaining, point);

                if (found) {
                    remaining = remaining.filter((shape) => shape !== found);
                    redraw(remaining);
                }
            };

            erase(start);

            return {
                move: erase,
                end: () => {
                    if (remaining !== before) {
                        store.commit(slide(), remaining);
                    }
                },
            };
        },
        move: (start) => {
            const before = store.shapes(slide());
            const found = findShape(before, start);
            let moved = null;

            if (!found) {
                return null;
            }

            return {
                move: (point) => {
                    moved = before.map((shape) => (shape === found ? translate(found, point.x - start.x, point.y - start.y) : shape));
                    redraw(moved);
                },
                end: () => {
                    if (moved) {
                        store.commit(slide(), moved);
                    }
                },
            };
        },
    };

    ['line', 'arrow', 'rect', 'ellipse'].forEach((type) => {
        starters[type] = (start) => {
            const shape = { type, color: settings.color, from: start, to: start };

            return {
                move: (point) => {
                    shape.to = point;
                    redraw([...store.shapes(slide()), shape]);
                },
                end: () => {
                    if (!isDot(shape.from, shape.to)) {
                        store.commit(slide(), [...store.shapes(slide()), shape]);
                    }
                },
            };
        };
    });

    canvas.addEventListener('pointerdown', (event) => {
        if (event.button !== 0 || gesture) {
            return;
        }

        const point = surface.point(event);

        if (settings.tool === 'text') {
            // Stops the browser from moving focus away from the new field.
            event.preventDefault();
            const target = slide();
            const color = settings.color;

            textInput.finish();
            textInput.open(point, color, (text) => {
                store.commit(target, [...store.shapes(target), { type: 'text', color, at: point, text }]);
            });

            return;
        }

        const started = starters[settings.tool]?.(point);

        if (!started) {
            return;
        }

        canvas.setPointerCapture(event.pointerId);
        gesture = { ...started, pointer: event.pointerId };
    });

    canvas.addEventListener('pointermove', (event) => {
        const point = surface.point(event);

        if (settings.tool === 'laser') {
            redraw();
            drawLaser(context, point);
            onLaser(point);

            return;
        }

        if (gesture?.pointer === event.pointerId) {
            gesture.move(point);
        }
    });

    const finish = (event) => {
        if (gesture?.pointer !== event.pointerId) {
            return;
        }

        const { end } = gesture;
        gesture = null;
        end();
        redraw();
    };

    canvas.addEventListener('pointerup', finish);
    canvas.addEventListener('pointercancel', finish);
    canvas.addEventListener('pointerleave', () => {
        if (settings.tool === 'laser') {
            redraw();
            onLaser(null);
        }
    });

    return {
        redraw: () => redraw(),
        showLaser: (point) => {
            redraw();

            if (point) {
                drawLaser(context, point);
            }
        },
        // A stroke must not continue onto another slide.
        abort: () => {
            gesture = null;
        },
    };
}
