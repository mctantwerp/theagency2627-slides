// Only the answer to the latest question may reach the screen.
export function createSearchRequest(url, onResult) {
    let controller = null;

    return async (term) => {
        controller?.abort();
        controller = new AbortController();

        const target = new URL(url, window.location.origin);
        target.searchParams.set('q', term);

        try {
            const response = await fetch(target, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: controller.signal,
            });

            if (!response.ok) {
                throw new Error(`Search failed with status ${response.status}`);
            }

            onResult(await response.text());
        } catch (error) {
            if (error.name !== 'AbortError') {
                onResult('<p class="search-empty">Zoeken lukt even niet.</p>');
            }
        }
    };
}
