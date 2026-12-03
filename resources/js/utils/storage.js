// Storage throws in some private windows; preferences are optional.
export function readPreference(key) {
    try {
        return localStorage.getItem(key);
    } catch {
        return null;
    }
}

export function savePreference(key, value) {
    try {
        localStorage.setItem(key, value);
    } catch {
        return;
    }
}
