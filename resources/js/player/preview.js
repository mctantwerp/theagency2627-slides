// A static copy of a slide, without anything that can play or take focus.
export function copySlide(slide) {
    const copy = slide.querySelector('.slide-frame').cloneNode(true);

    copy.inert = true;
    copy.querySelectorAll('iframe').forEach((frame) => frame.remove());

    return copy;
}
