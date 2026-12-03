import { textSize } from './geometry.js';

export const space = { width: 1600, height: 900 };

export function render(context, shapes) {
    const { canvas } = context;

    context.setTransform(1, 0, 0, 1, 0, 0);
    context.clearRect(0, 0, canvas.width, canvas.height);
    context.setTransform(canvas.width / space.width, 0, 0, canvas.height / space.height, 0, 0);
    shapes.forEach((shape) => drawShape(context, shape));
}

export function drawLaser(context, point) {
    context.beginPath();
    context.fillStyle = '#ff2d20';
    context.shadowColor = '#ff2d20';
    context.shadowBlur = 24;
    context.arc(point.x, point.y, 11, 0, Math.PI * 2);
    context.fill();
    context.shadowBlur = 0;
}

function drawShape(context, shape) {
    context.strokeStyle = shape.color;
    context.fillStyle = shape.color;
    context.lineWidth = 6;
    context.lineCap = 'round';
    context.lineJoin = 'round';

    if (shape.type === 'text') {
        context.font = `500 ${textSize}px Inter, sans-serif`;
        context.fillText(shape.text, shape.at.x, shape.at.y);

        return;
    }

    context.beginPath();
    trace(context, shape);
    context.stroke();
}

function trace(context, shape) {
    if (shape.type === 'pen') {
        const [first, ...rest] = shape.points;

        context.moveTo(first.x, first.y);
        [first, ...rest].forEach((point) => context.lineTo(point.x, point.y));

        return;
    }

    const { from, to } = shape;

    if (shape.type === 'rect') {
        context.rect(from.x, from.y, to.x - from.x, to.y - from.y);

        return;
    }

    if (shape.type === 'ellipse') {
        context.ellipse((from.x + to.x) / 2, (from.y + to.y) / 2, Math.abs(to.x - from.x) / 2, Math.abs(to.y - from.y) / 2, 0, 0, Math.PI * 2);

        return;
    }

    context.moveTo(from.x, from.y);
    context.lineTo(to.x, to.y);

    if (shape.type === 'arrow') {
        traceHead(context, from, to);
    }
}

function traceHead(context, from, to) {
    const angle = Math.atan2(to.y - from.y, to.x - from.x);

    [-1, 1].forEach((side) => {
        context.moveTo(to.x, to.y);
        context.lineTo(to.x - 28 * Math.cos(angle + side * 0.5), to.y - 28 * Math.sin(angle + side * 0.5));
    });
}
