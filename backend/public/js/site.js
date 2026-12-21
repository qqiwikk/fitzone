document.getElementById('burger')?.addEventListener('click', () => {
    document.getElementById('nav').classList.toggle('nav--open');
});

document.addEventListener('click', (event) => {
    const close = event.target.closest('.alert__close');
    if (close) {
        close.closest('.alert').remove();
    }
});
