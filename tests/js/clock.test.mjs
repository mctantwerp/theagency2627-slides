import assert from 'node:assert/strict';
import { test } from 'node:test';

import { formatElapsed } from '../../resources/js/player/presenter/clock.js';

test('formats elapsed time', () => {
    assert.equal(formatElapsed(0), '00:00');
    assert.equal(formatElapsed(65_400), '01:05');
    assert.equal(formatElapsed(3_600_000 + 61_000), '1:01:01');
    assert.equal(formatElapsed(-500), '00:00');
});
