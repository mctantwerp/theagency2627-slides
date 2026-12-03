// Keeps a presenter window in step with the other windows of its deck.
// Two ordinary tabs never move each other.
export function initSync(channel, { state, store, showLaser, isPresenter }) {
    let isApplying = false;

    // Applying a remote change must not send it back, or fast input would bounce.
    const apply = (change) => {
        isApplying = true;
        change();
        isApplying = false;
    };

    const post = (message) => channel.postMessage({ ...message, fromPresenter: isPresenter });

    const send = (message) => {
        if (!isApplying) {
            post(message);
        }
    };

    const receivers = {
        hello: () => post({ type: 'state', number: state.current(), drawings: store.drawings() }),
        state: ({ number, drawings }) =>
            apply(() => {
                drawings.forEach(([slide, shapes]) => store.commit(slide, shapes));
                state.go(number);
            }),
        slide: ({ number }) => apply(() => state.go(number)),
        drawing: ({ slide, shapes }) => apply(() => store.commit(slide, shapes)),
        laser: ({ laser }) => showLaser(laser),
    };

    channel.onmessage = ({ data }) => {
        if (isPresenter || data.fromPresenter) {
            receivers[data.type]?.(data);
        }
    };

    state.subscribe((number) => send({ type: 'slide', number }));
    store.subscribe((slide) => send({ type: 'drawing', slide, shapes: store.shapes(slide) }));
    post({ type: 'hello' });

    return { sendLaser: (laser) => send({ type: 'laser', laser }) };
}
