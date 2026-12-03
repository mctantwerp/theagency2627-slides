export function initFullscreen(player) {
    const button = player.querySelector('[data-action="fullscreen"]');

    // iPhone Safari has no element fullscreen.
    if (!document.fullscreenEnabled) {
        button.hidden = true;

        return () => {};
    }

    return () => {
        if (document.fullscreenElement) {
            document.exitFullscreen();

            return;
        }

        player.requestFullscreen();
    };
}
