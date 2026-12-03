// Keeps the windows of one deck in step through a BroadcastChannel.
export function initSync(channel, { state, store, showLaser }) {
    let isApplying = false;

    // Applying a remote change must not send it back, or fast input would bounce.
    const apply = (change) => {
        isApplying = true;
        change();
        isApplying = false;
    };

    const send = (message) => {
        if (!isApplying) {
            channel.postMessage(message);
        }
    };

    const receivers = {
        hello: () => channel.postMessage({ type: 'state', number: state.current(), drawings: store.drawings() }),
        state: ({ number, drawings }) =>
            apply(() => {
                drawings.forEach(([slide, shapes]) => store.commit(slide, shapes));
                state.go(number);
            }),
        slide: ({ number }) => apply(() => state.go(number)),
        drawing: ({ slide, shapes }) => apply(() => store.commit(slide, shapes)),
        laser: ({ laser }) => showLaser(laser),
    };

    channel.onmessage = ({ data }) => receivers[data.type]?.(data);

    state.subscribe((number) => send({ type: 'slide', number }));
    store.subscribe((slide) => send({ type: 'drawing', slide, shapes: store.shapes(slide) }));
    channel.postMessage({ type: 'hello' });

    return { sendLaser: (laser) => send({ type: 'laser', laser }) };
}
