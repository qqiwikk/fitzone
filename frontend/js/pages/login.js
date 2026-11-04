import { api } from '../api.js';
import { isLoggedIn, saveSession } from '../auth.js';
import { setFlash, showAlert } from '../flash.js';
import { formValues, setBusy, showErrors } from '../forms.js';
import { schemas, validate } from '../validators.js';

const form = document.getElementById('login-form');
const next = new URLSearchParams(location.search).get('next');
const target = next && /^[\w-]+\.html(\?.*)?$/.test(next) ? next : 'dashboard.html';

if (isLoggedIn()) {
    location.replace('dashboard.html');
}

form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const values = formValues(form);
    const errors = validate(values, schemas.login);

    if (Object.keys(errors).length > 0) {
        showErrors(form, errors);
        return;
    }

    setBusy(form, true, 'Вход…');

    try {
        const { token, user } = await api('/login', { method: 'POST', data: values });
        saveSession(token, user);
        setFlash(`С возвращением, ${user.name}!`);
        location.href = target;
    } catch (error) {
        if (error.status === 422) {
            showErrors(form, error.errors);
        } else {
            showAlert(document.getElementById('form-alert'), error.message, 'error');
        }
        setBusy(form, false);
    }
});
