export function createSlideState(total, initial) {
    const listeners = [];
    const clamp = (number) => Math.min(Math.max(number, 1), total);
    let current = clamp(initial);

    const go = (number) => {
        if (!Number.isInteger(number)) {
            return;
        }

        const target = clamp(number);

        if (target === current) {
            return;
        }

        current = target;
        listeners.forEach((listener) => listener(current));
    };

    return {
        total,
        current: () => current,
        go,
        next: () => go(current + 1),
        previous: () => go(current - 1),
        first: () => go(1),
        last: () => go(total),
        subscribe: (listener) => listeners.push(listener),
    };
}
