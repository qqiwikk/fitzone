import { api } from '../api.js';
import { getUser, requireAuth, saveUser } from '../auth.js';
import { STATUS_FILTERS, feedbackQuery, statsCards, statusLabel, toggleLabel } from '../admin.js';
import { fill, formatShortDate, fromTemplate, messageRow, renderPhotoCard } from '../dom.js';
import { setFlash, showAlert } from '../flash.js';
import { renderPagination } from '../pagination.js';

const flash = document.getElementById('flash');
const state = { status: '', feedbackPage: 1, photosPage: 1 };

const notify = (message, type = 'success') => showAlert(flash, message, type);

async function loadStats() {
    const { data } = await api('/admin/stats');

    document.getElementById('stats').replaceChildren(...statsCards(data).map(([value, label]) =>
        fill(fromTemplate('stat'), { value: String(value), label })));
}

function renderStatusFilters() {
    const box = document.getElementById('status-filters');

    box.replaceChildren(...STATUS_FILTERS.map(([key, name]) => {
        const link = document.createElement('a');
        link.href = key ? `?status=${key}` : '?';
        link.textContent = name;
        link.classList.toggle('active', key === state.status);
        link.addEventListener('click', (event) => {
            event.preventDefault();
            state.status = key;
            loadFeedback(1);
        });

        return link;
    }));
}

function feedbackRow(item) {
    const row = fill(fromTemplate('feedback-row'), {
        date: formatShortDate(item.created_at),
        name: item.name,
        email: item.email,
        phone: item.phone ?? '',
        subject: item.subject,
        message: item.message,
        status: statusLabel(item.is_processed),
    });

    row.querySelector('.badge').classList.toggle('badge--muted', item.is_processed);

    const toggle = row.querySelector('[data-action="toggle"]');
    toggle.textContent = toggleLabel(item.is_processed);
    toggle.addEventListener('click', () => run(async () => {
        const { message } = await api(`/admin/feedback/${item.id}`, {
            method: 'PATCH',
            data: { is_processed: !item.is_processed },
        });
        notify(message);
        await Promise.all([loadFeedback(state.feedbackPage), loadStats()]);
    }));

    row.querySelector('[data-action="delete"]').addEventListener('click', () => {
        if (!confirm(`Удалить заявку от ${item.name}?`)) {
            return;
        }

        run(async () => {
            const { message } = await api(`/admin/feedback/${item.id}`, { method: 'DELETE' });
            notify(message);
            await Promise.all([loadFeedback(state.feedbackPage), loadStats()]);
        });
    });

    return row;
}

async function loadFeedback(page = 1) {
    state.feedbackPage = page;
    renderStatusFilters();

    const box = document.getElementById('feedback');
    const pagination = document.getElementById('feedback-pagination');
    const { data, meta } = await api(feedbackQuery({ status: state.status, page }));

    if (data.length === 0 && page > 1) {
        return loadFeedback(page - 1);
    }

    if (data.length === 0) {
        box.replaceChildren(messageRow('Заявок нет.', 'form-card__hint'));
        pagination.replaceChildren();
        return;
    }

    const table = fromTemplate('feedback-table');
    table.querySelector('tbody').append(...data.map(feedbackRow));
    box.replaceChildren(table);
    renderPagination(pagination, meta, (next) => run(() => loadFeedback(next)));
}

function photoCard(photo) {
    const card = renderPhotoCard(photo);
    const meta = card.querySelector('[data-field="meta"]');
    meta.textContent = `${meta.textContent} · ${photo.author ?? 'без автора'}`;

    card.querySelector('[data-action="delete"]').addEventListener('click', () => {
        if (!confirm(`Удалить фото «${photo.title}»?`)) {
            return;
        }

        run(async () => {
            const { message } = await api(`/admin/photos/${photo.id}`, { method: 'DELETE' });
            notify(message);
            await Promise.all([loadPhotos(state.photosPage), loadStats()]);
        });
    });

    return card;
}

async function loadPhotos(page = 1) {
    state.photosPage = page;

    const box = document.getElementById('photos');
    const pagination = document.getElementById('photos-pagination');
    const { data, meta } = await api(`/admin/photos?page=${page}`);

    if (data.length === 0 && page > 1) {
        return loadPhotos(page - 1);
    }

    if (data.length === 0) {
        box.replaceChildren(messageRow('Фото нет.', 'form-card__hint'));
        pagination.replaceChildren();
        return;
    }

    const grid = document.createElement('div');
    grid.className = 'gallery mt-32';
    grid.append(...data.map(photoCard));
    box.replaceChildren(grid);
    renderPagination(pagination, meta, (next) => run(() => loadPhotos(next)));
}

async function run(action) {
    try {
        await action();
    } catch (error) {
        handleError(error);
    }
}

function handleError(error) {
    if (error.status === 401) {
        requireAuth();
    } else if (error.status === 403) {
        setFlash(error.message, 'error');
        location.replace('dashboard.html');
    } else {
        notify(error.message, 'error');
    }
}

async function init() {
    if (!requireAuth()) {
        return;
    }

    const { data: user } = await api('/me');
    saveUser(user);

    if (!user.is_admin) {
        setFlash('Доступ только для администратора.', 'error');
        location.replace('dashboard.html');
        return;
    }

    document.getElementById('admin').hidden = false;
    await Promise.all([loadStats(), loadFeedback(), loadPhotos()]);
}

if (getUser()?.is_admin === false) {
    setFlash('Доступ только для администратора.', 'error');
    location.replace('dashboard.html');
} else {
    run(init);
}
