import assert from 'node:assert/strict';
import { test } from 'node:test';

import { createDrawingStore } from '../../resources/js/player/drawing/store.js';

const line = { type: 'line', from: { x: 0, y: 0 }, to: { x: 10, y: 10 } };
const other = { type: 'line', from: { x: 5, y: 5 }, to: { x: 6, y: 6 } };

test('keeps the shapes of every slide apart', () => {
    const store = createDrawingStore();

    store.commit(1, [line]);
    store.commit(2, [other]);

    assert.deepEqual(store.shapes(1), [line]);
    assert.deepEqual(store.shapes(2), [other]);
    assert.deepEqual(store.shapes(3), []);
});

test('undoes one step at a time, per slide', () => {
    const store = createDrawingStore();

    store.commit(1, [line]);
    store.commit(1, [line, other]);
    store.commit(2, [other]);

    store.undo(1);
    assert.deepEqual(store.shapes(1), [line]);

    store.undo(1);
    store.undo(1);
    assert.deepEqual(store.shapes(1), []);
    assert.deepEqual(store.shapes(2), [other]);
});

test('can undo clearing a slide', () => {
    const store = createDrawingStore();

    store.commit(1, [line, other]);
    store.clear(1);
    assert.deepEqual(store.shapes(1), []);

    store.undo(1);
    assert.deepEqual(store.shapes(1), [line, other]);
});

test('does not record clearing an empty slide', () => {
    const store = createDrawingStore();

    store.commit(1, [line]);
    store.clear(1);
    store.clear(1);
    store.undo(1);

    assert.deepEqual(store.shapes(1), [line]);
});

test('tells subscribers which slide changed', () => {
    const store = createDrawingStore();
    const seen = [];

    store.subscribe((slide) => seen.push(slide));
    store.commit(4, [line]);
    store.undo(4);
    store.undo(4);

    assert.deepEqual(seen, [4, 4]);
});
