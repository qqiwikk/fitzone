import { API_URL } from './config.js';
import { clearSession, getToken } from './auth.js';

export class ApiError extends Error {
    constructor(status, message, errors = {}) {
        super(message);
        this.status = status;
        this.errors = errors;
    }
}

export async function api(path, { method = 'GET', data, form } = {}) {
    const headers = { Accept: 'application/json' };
    const token = getToken();
    let body;

    if (token) {
        headers.Authorization = `Bearer ${token}`;
    }

    if (form) {
        body = form;
    } else if (data !== undefined) {
        headers['Content-Type'] = 'application/json';
        body = JSON.stringify(data);
    }

    let response;

    try {
        response = await fetch(API_URL + path, { method, headers, body });
    } catch {
        throw new ApiError(0, 'Сервер недоступен. Проверьте, что backend запущен в Herd.');
    }

    if (response.status === 204) {
        return null;
    }

    const json = await response.json().catch(() => ({}));

    if (!response.ok) {
        if (response.status === 401 && token) {
            clearSession();
        }

        throw new ApiError(response.status, json.message || 'Ошибка запроса.', json.errors || {});
    }

    return json;
}
