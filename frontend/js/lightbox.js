function close() {
    document.querySelector('.lightbox')?.remove();
}

function open(image) {
    close();

    const box = document.createElement('div');
    box.className = 'lightbox';

    const big = document.createElement('img');
    big.src = image.src;
    big.alt = image.alt;

    const caption = document.createElement('div');
    caption.className = 'lightbox__caption';
    caption.textContent = image.dataset.caption || image.alt;

    box.append(big, caption);
    box.addEventListener('click', close);
    document.body.append(box);
}

document.addEventListener('click', (event) => {
    const image = event.target.closest('[data-lightbox]');
    if (image) {
        open(image);
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        close();
    }
});
