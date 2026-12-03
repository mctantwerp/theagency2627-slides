// Fades the toolbar while presenting, until the pointer or keyboard focus returns.
export function initIdle(player, delay = 3000) {
    let timer = null;

    const wake = () => {
        player.classList.remove('is-idle');
        clearTimeout(timer);
        timer = setTimeout(() => player.classList.add('is-idle'), delay);
    };

    ['pointermove', 'pointerdown', 'focusin'].forEach((type) => player.addEventListener(type, wake));
    wake();
}
