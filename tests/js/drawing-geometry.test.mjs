import assert from 'node:assert/strict';
import { test } from 'node:test';

import { findShape, hits, isDot, translate } from '../../resources/js/player/drawing/geometry.js';

const at = (x, y) => ({ x, y });
const line = { type: 'line', from: at(0, 0), to: at(100, 0) };
const rect = { type: 'rect', from: at(200, 200), to: at(100, 100) };
const ellipse = { type: 'ellipse', from: at(0, 0), to: at(200, 100) };
const pen = { type: 'pen', points: [at(0, 0), at(50, 50), at(100, 0)] };
const text = { type: 'text', at: at(100, 100), text: 'hallo' };

test('hits a line near its segment only', () => {
    assert.equal(hits(line, at(50, 8)), true);
    assert.equal(hits(line, at(50, 30)), false);
    assert.equal(hits(line, at(130, 0)), false);
});

test('hits the outline of a rectangle drawn in any direction', () => {
    assert.equal(hits(rect, at(100, 150)), true);
    assert.equal(hits(rect, at(150, 150)), false);
});

test('hits the outline of an ellipse', () => {
    assert.equal(hits(ellipse, at(100, 0)), true);
    assert.equal(hits(ellipse, at(100, 50)), false);
});

test('hits a freehand stroke and a text box', () => {
    assert.equal(hits(pen, at(25, 27)), true);
    assert.equal(hits(text, at(130, 80)), true);
    assert.equal(hits(text, at(130, 300)), false);
});

test('finds the shape drawn last', () => {
    const copy = { ...line };

    assert.equal(findShape([line, copy], at(50, 0)), copy);
    assert.equal(findShape([line], at(500, 500)), undefined);
});

test('moves every kind of shape without changing the original', () => {
    assert.deepEqual(translate(line, 5, 5).to, at(105, 5));
    assert.deepEqual(translate(pen, 1, 2).points[1], at(51, 52));
    assert.deepEqual(translate(text, -10, 0).at, at(90, 100));
    assert.deepEqual(line.from, at(0, 0));
});

test('treats a click without dragging as nothing to draw', () => {
    assert.equal(isDot(at(10, 10), at(11, 10)), true);
    assert.equal(isDot(at(10, 10), at(40, 10)), false);
});
