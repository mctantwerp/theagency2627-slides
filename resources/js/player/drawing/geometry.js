// All coordinates are in a 1600 by 900 space, independent of the screen size.
export const textSize = 40;

const tolerance = 14;

export function hits(shape, point) {
    if (shape.type === 'pen') {
        return outlineHit(shape.points, point);
    }

    if (shape.type === 'text') {
        return textHit(shape, point);
    }

    if (shape.type === 'rect') {
        const { from, to } = shape;

        return outlineHit([from, { x: to.x, y: from.y }, to, { x: from.x, y: to.y }, from], point);
    }

    if (shape.type === 'ellipse') {
        return outlineHit(ellipsePoints(shape), point);
    }

    return outlineHit([shape.from, shape.to], point);
}

export function findShape(shapes, point) {
    return shapes.findLast((shape) => hits(shape, point));
}

export function translate(shape, horizontal, vertical) {
    const move = (point) => ({ x: point.x + horizontal, y: point.y + vertical });

    if (shape.type === 'pen') {
        return { ...shape, points: shape.points.map(move) };
    }

    if (shape.type === 'text') {
        return { ...shape, at: move(shape.at) };
    }

    return { ...shape, from: move(shape.from), to: move(shape.to) };
}

export function isDot(from, to) {
    return Math.hypot(to.x - from.x, to.y - from.y) < 4;
}

function ellipsePoints({ from, to }) {
    return Array.from({ length: 73 }, (_, step) => {
        const angle = (step / 72) * Math.PI * 2;

        return {
            x: (from.x + to.x) / 2 + (Math.abs(to.x - from.x) / 2) * Math.cos(angle),
            y: (from.y + to.y) / 2 + (Math.abs(to.y - from.y) / 2) * Math.sin(angle),
        };
    });
}

function outlineHit(points, point) {
    if (points.length === 1) {
        return distanceToSegment(point, points[0], points[0]) <= tolerance;
    }

    return points.slice(1).some((end, index) => distanceToSegment(point, points[index], end) <= tolerance);
}

function textHit({ at, text }, point) {
    const width = text.length * textSize * 0.55;

    if (point.x < at.x || point.x > at.x + width) {
        return false;
    }

    return point.y >= at.y - textSize && point.y <= at.y + textSize * 0.3;
}

function distanceToSegment(point, start, end) {
    const horizontal = end.x - start.x;
    const vertical = end.y - start.y;
    const length = horizontal * horizontal + vertical * vertical;
    const along = length === 0 ? 0 : ((point.x - start.x) * horizontal + (point.y - start.y) * vertical) / length;
    const ratio = Math.min(Math.max(along, 0), 1);

    return Math.hypot(point.x - start.x - ratio * horizontal, point.y - start.y - ratio * vertical);
}
