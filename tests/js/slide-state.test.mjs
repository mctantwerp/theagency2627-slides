import assert from 'node:assert/strict';
import { test } from 'node:test';

import { createSlideState } from '../../resources/js/player/slide-state.js';

test('starts at the given slide, clamped to the deck', () => {
    assert.equal(createSlideState(5, 3).current(), 3);
    assert.equal(createSlideState(5, 99).current(), 5);
    assert.equal(createSlideState(5, 0).current(), 1);
});

test('never moves past either end', () => {
    const state = createSlideState(2, 1);

    state.previous();
    assert.equal(state.current(), 1);

    state.next();
    state.next();
    assert.equal(state.current(), 2);
});

test('jumps to the first and last slide', () => {
    const state = createSlideState(7, 4);

    state.last();
    assert.equal(state.current(), 7);

    state.first();
    assert.equal(state.current(), 1);
});

test('tells subscribers only about real changes', () => {
    const state = createSlideState(3, 1);
    const seen = [];

    state.subscribe((number) => seen.push(number));
    state.previous();
    state.go(2);
    state.go(2);
    state.go(Number.NaN);

    assert.deepEqual(seen, [2]);
});
