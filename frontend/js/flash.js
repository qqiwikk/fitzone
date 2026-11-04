const FLASH_KEY = 'fitzone_flash';

export function setFlash(message, type = 'success') {
    sessionStorage.setItem(FLASH_KEY, JSON.stringify({ message, type }));
}

export function takeFlash() {
    const raw = sessionStorage.getItem(FLASH_KEY);
    sessionStorage.removeItem(FLASH_KEY);

    try {
        return raw ? JSON.parse(raw) : null;
    } catch {
        return null;
    }
}

export function showAlert(container, message, type = 'success') {
    const alert = document.createElement('div');
    alert.className = `alert alert--${type}`;
    alert.setAttribute('role', 'alert');

    const text = document.createElement('span');
    text.textContent = message;

    const close = document.createElement('button');
    close.type = 'button';
    close.className = 'alert__close';
    close.setAttribute('aria-label', 'Закрыть');
    close.textContent = '×';
    close.addEventListener('click', () => alert.remove());

    alert.append(text, close);
    container.replaceChildren(alert);
    alert.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}
