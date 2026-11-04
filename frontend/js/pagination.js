export function pageNumbers(current, last) {
    if (last <= 7) {
        return Array.from({ length: last }, (_, i) => i + 1);
    }

    const pages = new Set([1, last, current - 1, current, current + 1]);
    const sorted = [...pages].filter((page) => page >= 1 && page <= last).sort((a, b) => a - b);
    const result = [];

    sorted.forEach((page, index) => {
        if (index > 0 && page - sorted[index - 1] > 1) {
            result.push('…');
        }
        result.push(page);
    });

    return result;
}

function item(label, page, { active = false, disabled = false } = {}, onPage) {
    const li = document.createElement('li');

    if (active || disabled || page === null) {
        li.className = active ? 'is-active' : 'is-disabled';
        const span = document.createElement('span');
        span.textContent = label;
        li.append(span);
        return li;
    }

    const link = document.createElement('a');
    link.href = `?page=${page}`;
    link.textContent = label;
    link.addEventListener('click', (event) => {
        event.preventDefault();
        onPage(page);
    });
    li.append(link);

    return li;
}

export function renderPagination(container, meta, onPage) {
    container.replaceChildren();

    if (!meta || meta.last_page <= 1) {
        return;
    }

    const list = document.createElement('ul');
    list.className = 'pagination';

    const { current_page: current, last_page: last } = meta;

    list.append(item('←', current - 1, { disabled: current === 1 }, onPage));

    for (const page of pageNumbers(current, last)) {
        list.append(page === '…'
            ? item('…', null, {}, onPage)
            : item(String(page), page, { active: page === current }, onPage));
    }

    list.append(item('→', current + 1, { disabled: current === last }, onPage));

    container.append(list);
}
