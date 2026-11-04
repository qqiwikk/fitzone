import { api } from '../api.js';
import { messageRow, renderPhotoCard } from '../dom.js';
import { renderPagination } from '../pagination.js';

const filters = document.getElementById('filters');
const grid = document.getElementById('photos');
const summary = document.getElementById('summary');
const pagination = document.getElementById('pagination');

let categories = {};

function readState() {
    const params = new URLSearchParams(location.search);

    return {
        category: params.get('category') || '',
        page: Number(params.get('page')) || 1,
    };
}

function writeState(state) {
    const params = new URLSearchParams();
    if (state.category) params.set('category', state.category);
    if (state.page > 1) params.set('page', state.page);

    const query = params.toString();
    history.pushState(state, '', query ? `?${query}` : location.pathname);
}

function renderFilters(active) {
    const items = [['', 'Все'], ...Object.entries(categories)];

    filters.replaceChildren(...items.map(([key, name]) => {
        const link = document.createElement('a');
        link.href = key ? `?category=${key}` : '?';
        link.textContent = name;
        link.classList.toggle('active', key === active);
        link.addEventListener('click', (event) => {
            event.preventDefault();
            go({ category: key, page: 1 });
        });

        return link;
    }));
}

async function load({ category, page }) {
    renderFilters(category);
    grid.replaceChildren(messageRow('Загрузка…'));
    summary.textContent = '';
    pagination.replaceChildren();

    const params = new URLSearchParams({ page });
    if (category) params.set('category', category);

    try {
        const { data, meta } = await api(`/photos?${params}`);

        if (data.length === 0) {
            grid.replaceChildren(messageRow('В этой категории пока нет фотографий.', 'empty'));
            return;
        }

        grid.replaceChildren(...data.map(renderPhotoCard));
        summary.textContent = `Показаны ${meta.from}–${meta.to} из ${meta.total}`;
        renderPagination(pagination, meta, (next) => go({ category, page: next }));
    } catch (error) {
        grid.replaceChildren(messageRow(error.message, 'empty'));
    }
}

function go(state) {
    writeState(state);
    load(state);
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

window.addEventListener('popstate', () => load(readState()));

try {
    ({ data: categories } = await api('/photos/categories'));
} catch {
    categories = {};
}

load(readState());
