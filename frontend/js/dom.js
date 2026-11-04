const dateFormat = new Intl.DateTimeFormat('ru-RU', { day: 'numeric', month: 'long', year: 'numeric' });
const shortDateFormat = new Intl.DateTimeFormat('ru-RU');

export function formatDate(iso) {
    return dateFormat.format(new Date(iso));
}

export function formatShortDate(iso) {
    return shortDateFormat.format(new Date(iso));
}

export function fromTemplate(id) {
    return document.getElementById(id).content.firstElementChild.cloneNode(true);
}

export function fill(root, values) {
    for (const [selector, value] of Object.entries(values)) {
        const node = root.querySelector(`[data-field="${selector}"]`);

        if (!node) {
            continue;
        }

        if (node.tagName === 'IMG') {
            node.src = value;
        } else if (node.tagName === 'A') {
            node.href = value;
        } else {
            node.textContent = value;
        }
    }

    return root;
}

export function renderPhotoCard(photo) {
    const card = fromTemplate('photo-card');
    fill(card, {
        image: photo.url,
        title: photo.title,
        link: `photo.html?id=${photo.id}`,
        meta: photo.created_at ? `${photo.category_name} · ${formatDate(photo.created_at)}` : photo.category_name,
    });

    const image = card.querySelector('img');
    image.alt = photo.title;
    image.dataset.caption = photo.title;

    return card;
}

export function messageRow(text, className = 'loading') {
    const p = document.createElement('p');
    p.className = className;
    p.textContent = text;

    return p;
}
