import assert from 'node:assert/strict';
import { test } from 'node:test';

import { createDrawingStore } from '../../resources/js/player/drawing/store.js';
import { createSlideState } from '../../resources/js/player/slide-state.js';
import { initSync } from '../../resources/js/player/sync.js';

// Behaves like BroadcastChannel: delivers to everyone but the sender, but only when flushed.
function createBus() {
    const channels = [];
    const queue = [];

    return {
        sent: queue,
        channel() {
            const channel = {
                onmessage: null,
                postMessage: (message) => queue.push({ from: channel, message: structuredClone(message) }),
            };

            channels.push(channel);

            return channel;
        },
        flush() {
            let delivered = 0;

            while (queue.length > 0 && delivered++ < 100) {
                const { from, message } = queue.shift();

                channels.filter((channel) => channel !== from).forEach((channel) => channel.onmessage?.({ data: message }));
            }
        },
    };
}

function createWindow(bus, number = 1, isPresenter = false) {
    const state = createSlideState(10, number);
    const store = createDrawingStore();
    const lasers = [];
    const sync = initSync(bus.channel(), { state, store, isPresenter, showLaser: (laser) => lasers.push(laser) });

    return { state, store, sync, lasers };
}

const line = { type: 'line', from: { x: 0, y: 0 }, to: { x: 9, y: 9 } };

test('moves the other window along', () => {
    const bus = createBus();
    const audience = createWindow(bus);
    const presenter = createWindow(bus, 1, true);
    bus.flush();

    presenter.state.go(4);
    bus.flush();
    assert.equal(audience.state.current(), 4);

    audience.state.next();
    bus.flush();
    assert.equal(presenter.state.current(), 5);
});

test('does not bounce back when pressing faster than messages arrive', () => {
    const bus = createBus();
    const audience = createWindow(bus);
    const presenter = createWindow(bus, 1, true);
    bus.flush();

    presenter.state.next();
    presenter.state.next();
    bus.flush();

    assert.equal(presenter.state.current(), 3);
    assert.equal(audience.state.current(), 3);
    assert.equal(bus.sent.length, 0);
});

test('shares drawings both ways without echoing them', () => {
    const bus = createBus();
    const audience = createWindow(bus);
    const presenter = createWindow(bus, 1, true);
    bus.flush();

    presenter.store.commit(2, [line]);
    bus.flush();
    assert.deepEqual(audience.store.shapes(2), [line]);

    audience.store.clear(2);
    bus.flush();
    assert.deepEqual(presenter.store.shapes(2), []);
});

test('brings a window that joins later up to date', () => {
    const bus = createBus();
    const audience = createWindow(bus, 6);
    audience.store.commit(6, [line]);
    bus.flush();

    const presenter = createWindow(bus, 1, true);
    bus.flush();

    assert.equal(presenter.state.current(), 6);
    assert.deepEqual(presenter.store.shapes(6), [line]);
});

test('passes the laser pointer on', () => {
    const bus = createBus();
    const audience = createWindow(bus);
    const presenter = createWindow(bus, 1, true);

    presenter.sync.sendLaser({ slide: 1, point: { x: 5, y: 5 } });
    bus.flush();

    assert.deepEqual(audience.lasers, [{ slide: 1, point: { x: 5, y: 5 } }]);
});

test('leaves two ordinary tabs of the same deck alone', () => {
    const bus = createBus();
    const first = createWindow(bus, 6);
    const second = createWindow(bus, 2);
    bus.flush();
    assert.equal(second.state.current(), 2);

    first.state.next();
    first.store.commit(7, [line]);
    bus.flush();

    assert.equal(second.state.current(), 2);
    assert.deepEqual(second.store.shapes(7), []);
});
