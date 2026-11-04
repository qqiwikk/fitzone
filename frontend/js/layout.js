import { api } from './api.js';
import { clearSession, getUser, isLoggedIn } from './auth.js';
import { setFlash, showAlert, takeFlash } from './flash.js';

async function includePartials() {
    const slots = document.querySelectorAll('[data-include]');

    await Promise.all([...slots].map(async (slot) => {
        const response = await fetch(`partials/${slot.dataset.include}.html`);
        slot.outerHTML = await response.text();
    }));
}

function markActiveLink() {
    const page = document.body.dataset.page;
    document.querySelectorAll(`[data-nav="${page}"]`).forEach((link) => link.classList.add('active'));
}

function setupTheme() {
    const root = document.documentElement;

    document.getElementById('theme-toggle')?.addEventListener('click', () => {
        const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        root.setAttribute('data-theme', next);
        try {
            localStorage.setItem('theme', next);
        } catch {}
    });
}

function setupMenu() {
    const nav = document.getElementById('nav');
    document.getElementById('burger')?.addEventListener('click', () => nav.classList.toggle('nav--open'));
}

function setupAuthButtons() {
    const loggedIn = isLoggedIn();

    document.querySelectorAll('[data-auth="guest"]').forEach((node) => { node.hidden = loggedIn; });
    document.querySelectorAll('[data-auth="user"]').forEach((node) => { node.hidden = !loggedIn; });

    const name = document.querySelector('[data-user-name]');
    if (name && loggedIn) {
        name.textContent = getUser()?.name ?? 'Кабинет';
    }

    document.getElementById('logout')?.addEventListener('click', async () => {
        try {
            await api('/logout', { method: 'POST' });
        } catch {}

        clearSession();
        setFlash('Вы вышли из аккаунта.');
        location.href = 'index.html';
    });
}

function setupFooter() {
    const year = document.querySelector('[data-year]');
    if (year) {
        year.textContent = new Date().getFullYear();
    }
}

function showFlash() {
    const flash = takeFlash();
    const container = document.getElementById('flash');

    if (flash && container) {
        showAlert(container, flash.message, flash.type);
    }
}

await includePartials();
markActiveLink();
setupTheme();
setupMenu();
setupAuthButtons();
setupFooter();
showFlash();
