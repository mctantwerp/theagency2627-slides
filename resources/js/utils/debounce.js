export function debounce(callback, delay) {
    let timer = null;

    return (...parameters) => {
        clearTimeout(timer);
        timer = setTimeout(() => callback(...parameters), delay);
    };
}
