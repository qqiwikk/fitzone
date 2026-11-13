import { api } from '../api.js';
import { requireAuth, saveUser } from '../auth.js';
import { fill, formatDate, formatShortDate, fromTemplate, messageRow, renderPhotoCard } from '../dom.js';
import { renderPagination } from '../pagination.js';

const shorten = (text, length) => (text.length > length ? `${text.slice(0, length)}…` : text);

async function loadProfile() {
    const { data: user } = await api('/me');
    saveUser(user);

    document.getElementById('avatar').textContent = user.name.charAt(0).toUpperCase();
    document.getElementById('profile-name').textContent = user.name;
    document.getElementById('profile-email').textContent = user.email;
    document.getElementById('profile-since').textContent = `В клубе с ${formatDate(user.created_at)}`;
    document.getElementById('admin-link').hidden = !user.is_admin;
}

async function loadMessages(page = 1) {
    const box = document.getElementById('messages');
    const { data, meta } = await api(`/me/feedback?page=${page}`);

    if (data.length === 0) {
        box.replaceChildren(messageRow('Заявок пока нет.', 'form-card__hint'));
        return;
    }

    const table = fromTemplate('messages-table');
    table.querySelector('tbody').append(...data.map((item) => fill(fromTemplate('message-row'), {
        date: formatShortDate(item.created_at),
        subject: item.subject,
        message: shorten(item.message, 60),
        status: item.is_processed ? 'Обработана' : 'Новая',
    })));

    box.replaceChildren(table);
    renderPagination(document.getElementById('messages-pagination'), meta, loadMessages);
}

async function loadPhotos(page = 1) {
    const box = document.getElementById('photos');
    const { data, meta } = await api(`/me/photos?page=${page}`);

    if (data.length === 0) {
        const hint = messageRow('Вы ещё не добавляли фото. ', 'form-card__hint');
        const link = document.createElement('a');
        link.href = 'upload.html';
        link.className = 'badge';
        link.textContent = 'Добавить';
        hint.append(link);
        box.replaceChildren(hint);
        return;
    }

    const grid = document.createElement('div');
    grid.className = 'gallery mt-32';
    grid.append(...data.map(renderPhotoCard));

    box.replaceChildren(grid);
    renderPagination(document.getElementById('photos-pagination'), meta, loadPhotos);
}

if (requireAuth()) {
    try {
        await Promise.all([loadProfile(), loadMessages(), loadPhotos()]);
    } catch (error) {
        if (error.status === 401) {
            requireAuth();
        } else {
            document.getElementById('messages').replaceChildren(messageRow(error.message, 'empty'));
        }
    }
}
