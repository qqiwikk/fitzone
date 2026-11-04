import { setFlash } from './flash.js';

const TOKEN_KEY = 'fitzone_token';
const USER_KEY = 'fitzone_user';

export function getToken() {
    return localStorage.getItem(TOKEN_KEY);
}

export function getUser() {
    try {
        return JSON.parse(localStorage.getItem(USER_KEY));
    } catch {
        return null;
    }
}

export function isLoggedIn() {
    return Boolean(getToken());
}

export function saveSession(token, user) {
    localStorage.setItem(TOKEN_KEY, token);
    saveUser(user);
}

export function saveUser(user) {
    localStorage.setItem(USER_KEY, JSON.stringify(user));
}

export function clearSession() {
    localStorage.removeItem(TOKEN_KEY);
    localStorage.removeItem(USER_KEY);
}

export function requireAuth() {
    if (isLoggedIn()) {
        return true;
    }

    setFlash('Войдите в аккаунт, чтобы открыть эту страницу.', 'error');
    const next = encodeURIComponent(location.pathname.split('/').pop() + location.search);
    location.replace(`login.html?next=${next}`);

    return false;
}
