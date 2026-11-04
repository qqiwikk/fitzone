export function formValues(form) {
    const values = {};

    for (const element of form.elements) {
        if (!element.name) {
            continue;
        }

        if (element.type === 'checkbox') {
            values[element.name] = element.checked;
        } else if (element.type === 'file') {
            values[element.name] = element.files[0] ?? null;
        } else {
            values[element.name] = element.value;
        }
    }

    return values;
}

export function clearErrors(form) {
    form.querySelectorAll('.field__error').forEach((node) => node.remove());
    form.querySelectorAll('.field__input--error').forEach((node) => node.classList.remove('field__input--error'));
}

export function showErrors(form, errors) {
    clearErrors(form);

    for (const [name, messages] of Object.entries(errors)) {
        const input = form.elements.namedItem(name);
        const message = Array.isArray(messages) ? messages[0] : messages;

        if (!input) {
            continue;
        }

        const error = document.createElement('span');
        error.className = 'field__error';
        error.textContent = message;

        input.classList.add('field__input--error');
        (input.closest('.field, .checkbox') ?? input).after(error);
    }

    const first = form.querySelector('.field__input--error');
    first?.focus();
}

export function setBusy(form, busy, label = 'Отправка…') {
    const button = form.querySelector('[type="submit"]');

    if (!button) {
        return;
    }

    if (busy) {
        button.dataset.label = button.textContent;
        button.textContent = label;
    } else if (button.dataset.label) {
        button.textContent = button.dataset.label;
    }

    button.disabled = busy;
}
