import { api } from '../api.js';
import { getUser } from '../auth.js';
import { showAlert } from '../flash.js';
import { clearErrors, formValues, setBusy, showErrors } from '../forms.js';
import { schemas, validate } from '../validators.js';

const form = document.getElementById('feedback-form');
const alertBox = document.getElementById('form-alert');
const counter = document.getElementById('message-counter');
const preselected = new URLSearchParams(location.search).get('subject');

function updateCounter() {
    counter.textContent = `${form.message.value.length} / ${form.message.maxLength}`;
}

function prefillUser() {
    const user = getUser();
    if (user) {
        form.name.value ||= user.name;
        form.email.value ||= user.email;
    }
}

try {
    const { data: subjects } = await api('/feedback/subjects');

    for (const subject of subjects) {
        form.subject.add(new Option(subject, subject, false, subject === preselected));
    }
} catch (error) {
    showAlert(alertBox, error.message, 'error');
}

prefillUser();
updateCounter();
form.message.addEventListener('input', updateCounter);

form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const values = formValues(form);
    const errors = validate(values, schemas.feedback);

    if (Object.keys(errors).length > 0) {
        showErrors(form, errors);
        return;
    }

    clearErrors(form);
    setBusy(form, true);

    try {
        const { message } = await api('/feedback', { method: 'POST', data: values });
        form.reset();
        prefillUser();
        updateCounter();
        showAlert(alertBox, message);
    } catch (error) {
        if (error.status === 422) {
            showErrors(form, error.errors);
        } else {
            showAlert(alertBox, error.message, 'error');
        }
    } finally {
        setBusy(form, false);
    }
});
