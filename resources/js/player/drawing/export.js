import { space } from './render.js';

export async function exportSlide(frame, drawing, filename) {
    const { toCanvas } = await import('html-to-image');
    const image = await toCanvas(frame, {
        pixelRatio: space.width / frame.offsetWidth,
        // Embedded players cannot be captured.
        filter: (node) => node.nodeName !== 'IFRAME',
    });

    image.getContext('2d').setTransform(1, 0, 0, 1, 0, 0);
    image.getContext('2d').drawImage(drawing, 0, 0, image.width, image.height);

    const link = document.createElement('a');

    link.download = filename;
    link.href = image.toDataURL('image/png');
    link.click();
}
