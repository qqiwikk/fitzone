import { api } from '../api.js';
import { renderPhotoCard } from '../dom.js';

const section = document.getElementById('latest');
const grid = document.getElementById('latest-photos');

try {
    const { data } = await api('/home');

    if (data.length > 0) {
        grid.replaceChildren(...data.map(renderPhotoCard));
        section.hidden = false;
    }
} catch {
    section.hidden = true;
}
