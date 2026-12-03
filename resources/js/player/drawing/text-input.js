import { space } from './render.js';
import { textSize } from './geometry.js';

export function createTextInput(stage, canvas) {
    let input = null;

    const close = () => {
        const field = input;
        input = null;
        field?.remove();
    };

    const open = (point, color, onCommit) => {
        const field = document.createElement('input');
        const scale = canvas.offsetWidth / space.width;
        let isCancelled = false;

        field.type = 'text';
        field.className = 'drawing-text';
        field.setAttribute('aria-label', 'Tekst op de slide');
        Object.assign(field.style, {
            left: `${canvas.offsetLeft + point.x * scale}px`,
            top: `${canvas.offsetTop + (point.y - textSize) * scale}px`,
            fontSize: `${textSize * scale}px`,
            color,
        });

        field.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                isCancelled = true;
                field.blur();
            }

            if (event.key === 'Enter') {
                field.blur();
            }
        });
        field.addEventListener('blur', () => {
            const text = field.value.trim();

            if (!isCancelled && text !== '') {
                onCommit(text);
            }

            if (input === field) {
                close();
            }
        });

        input = field;
        stage.append(field);
        field.focus();
    };

    // Blurring commits whatever was typed.
    return { open, finish: () => input?.blur() };
}
