export function formatElapsed(milliseconds) {
    const total = Math.max(Math.floor(milliseconds / 1000), 0);
    const hours = Math.floor(total / 3600);
    const rest = [Math.floor(total / 60) % 60, total % 60].map((part) => String(part).padStart(2, '0')).join(':');

    return hours > 0 ? `${hours}:${rest}` : rest;
}

export function initClock(player) {
    const elapsed = player.querySelector('[data-elapsed]');
    const time = player.querySelector('[data-time]');
    const key = `presenter-start:${player.dataset.slug}`;
    let start = readStart(key);

    const tick = () => {
        elapsed.textContent = formatElapsed(Date.now() - start);
        time.textContent = new Date().toLocaleTimeString('nl-BE', { hour: '2-digit', minute: '2-digit' });
    };

    player.querySelector('[data-reset]').addEventListener('click', () => {
        start = Date.now();
        saveStart(key, start);
        tick();
    });

    saveStart(key, start);
    setInterval(tick, 1000);
    tick();
}

// The timer survives a reload of this window.
function readStart(key) {
    try {
        return Number(sessionStorage.getItem(key)) || Date.now();
    } catch {
        return Date.now();
    }
}

function saveStart(key, start) {
    try {
        sessionStorage.setItem(key, String(start));
    } catch {
        return;
    }
}
