import { debounce } from '../utils/debounce';
import { createSearchRequest } from './request';

export function initSearch() {
    const dialog = document.querySelector('[data-search-dialog]');

    if (!dialog) {
        return;
    }

    const input = dialog.querySelector('[data-search-input]');
    const output = dialog.querySelector('[data-search-output]');
    const request = createSearchRequest(input.form.action, (html) => {
        output.innerHTML = html;
    });
    const search = debounce(() => request(input.value), 200);

    const open = () => {
        if (dialog.open) {
            return;
        }

        dialog.showModal();
        input.select();
    };

    document.addEventListener('keydown', (event) => {
        if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            open();
        }
    });

    input.addEventListener('input', search);
    dialog.querySelector('[data-search-close]').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });
    dialog.addEventListener('keydown', (event) => moveThroughResults(event, input, output));
}

function moveThroughResults(event, input, output) {
    if (!['ArrowDown', 'ArrowUp'].includes(event.key)) {
        return;
    }

    const items = [input, ...output.querySelectorAll('.search-result')];
    const step = event.key === 'ArrowDown' ? 1 : -1;
    const target = items[items.indexOf(document.activeElement) + step];

    event.preventDefault();
    target?.focus();
}
