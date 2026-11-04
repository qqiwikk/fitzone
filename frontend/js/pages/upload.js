import { api } from '../api.js';
import { requireAuth } from '../auth.js';
import { setFlash, showAlert } from '../flash.js';
import { formValues, setBusy, showErrors } from '../forms.js';
import { schemas, validate } from '../validators.js';

const form = document.getElementById('upload-form');
const select = document.getElementById('category');
const preview = document.getElementById('preview');

if (requireAuth()) {
    const { data: categories } = await api('/photos/categories');

    for (const [key, name] of Object.entries(categories)) {
        select.add(new Option(name, key));
    }

    form.image.addEventListener('change', () => {
        const file = form.image.files[0];
        preview.hidden = !file;
        if (file) {
            preview.src = URL.createObjectURL(file);
        }
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const errors = validate(formValues(form), schemas.photo);
        if (Object.keys(errors).length > 0) {
            showErrors(form, errors);
            return;
        }

        setBusy(form, true, 'Загрузка…');

        try {
            const { data, message } = await api('/photos', { method: 'POST', form: new FormData(form) });
            setFlash(message);
            location.href = `photo.html?id=${data.id}`;
        } catch (error) {
            if (error.status === 422) {
                showErrors(form, error.errors);
            } else {
                showAlert(document.getElementById('flash'), error.message, 'error');
            }
            setBusy(form, false);
        }
    });
}
