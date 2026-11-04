import { api } from '../api.js';
import { getUser } from '../auth.js';
import { fill, formatDate, fromTemplate, messageRow } from '../dom.js';
import { setFlash, showAlert } from '../flash.js';

const container = document.getElementById('photo');
const id = new URLSearchParams(location.search).get('id');

async function remove(photo) {
    if (!confirm('Удалить это фото?')) {
        return;
    }

    try {
        const { message } = await api(`/photos/${photo.id}`, { method: 'DELETE' });
        setFlash(message);
        location.href = 'dashboard.html';
    } catch (error) {
        showAlert(document.getElementById('flash'), error.message, 'error');
    }
}

try {
    const { data: photo } = await api(`/photos/${encodeURIComponent(id)}`);
    const view = fromTemplate('photo-view');
    const author = photo.author ? ` · автор: ${photo.author}` : '';

    fill(view, {
        image: photo.url,
        category: photo.category_name,
        title: photo.title,
        description: photo.description ?? '',
        meta: `Добавлено ${formatDate(photo.created_at)}${author}`,
    });

    const image = view.querySelector('img');
    image.alt = photo.title;
    image.dataset.caption = photo.title;

    const deleteButton = view.querySelector('[data-delete]');
    if (photo.user_id !== null && photo.user_id === getUser()?.id) {
        deleteButton.hidden = false;
        deleteButton.addEventListener('click', () => remove(photo));
    }

    document.title = `${photo.title} — FitZone`;
    container.replaceChildren(view);
} catch (error) {
    container.replaceChildren(messageRow(error.status === 404 ? 'Фото не найдено.' : error.message, 'empty'));
}
