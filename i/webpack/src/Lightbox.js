// Модальное окно и галерея на Bootstrap 5 (Modal + Carousel) - замена ekko-lightbox.
//
// Разметка (атрибут тот же, что у ekko-lightbox, поэтому старые ссылки работают без изменений):
//   <a href="/img/1.jpg" data-toggle="lightbox" data-gallery="photos" data-title="Подпись">…</a>
//   data-toggle="lightbox"  - открыть ссылку в окне (можно и data-bs-toggle="lightbox")
//   data-gallery="имя"      - все ссылки с одинаковым именем листаются в окне как галерея (стрелки, клавиши ←/→, свайп)
//   data-title="…"          - заголовок окна (у галереи - подпись картинки)
//   data-type="…"           - image | ajax | iframe | youtube; по умолчанию: картинка - по расширению в пути адреса,
//                             youtube - по адресу ролика, остальное грузится по AJAX и вставляется в окно (со <script>)
//   data-size="…"           - sm | lg | xl | fullscreen (по умолчанию: картинки и видео - xl, AJAX - обычное окно)
//   data-remote="…"         - адрес вместо href
// Из JS: Lightbox.open({url, title, type, size}), Lightbox.close(). События - обычные события модального окна Bootstrap
// (show.bs.modal, shown.bs.modal, hide.bs.modal, hidden.bs.modal) на элементе .lightbox-modal.
import $ from "jquery";
import { Modal, Carousel } from "bootstrap";

const SELECTOR = '[data-toggle="lightbox"], [data-bs-toggle="lightbox"]';
const IMAGE_PATH = /\.(avif|bmp|gif|jpe?g|png|svg|webp)$/i;
const YOUTUBE_URL = /(?:youtube(?:-nocookie)?\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([\w-]{11})/i;
const SIZES = ['sm', 'lg', 'xl', 'fullscreen'];

let modalEl = null; // Одно окно на страницу, переиспользуется
let loadId = 0; // Номер открытия: ответ AJAX от уже закрытого окна не должен попасть в новое

const escapeHtml = text => String(text ?? '').replace(/[&<>"']/g, ch => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
})[ch]);

function detectType(url, type) {
    if (type) {
        return type;
    }
    if (YOUTUBE_URL.test(url)) {
        return 'youtube';
    }
    if (url.startsWith('data:image/')) {
        return 'image';
    }
    // Смотрим только путь: у /_crop_image?uri=photo.jpg в параметрах есть .jpg, но это страница, а не картинка
    return IMAGE_PATH.test(new URL(url, location.href).pathname) ? 'image' : 'ajax';
}

function getModal() {
    if (modalEl) {
        return modalEl;
    }
    modalEl = document.createElement('div');
    modalEl.className = 'modal fade lightbox-modal';
    modalEl.tabIndex = -1;
    modalEl.setAttribute('aria-hidden', 'true');
    modalEl.innerHTML = `
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5"></h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                </div>
                <div class="modal-body"></div>
            </div>
        </div>`;
    document.body.appendChild(modalEl);

    modalEl.addEventListener('hidden.bs.modal', () => {
        loadId++;
        const carousel = modalEl.querySelector('.carousel');
        if (carousel) {
            Carousel.getInstance(carousel)?.dispose();
        }
        modalEl.querySelector('.modal-body').innerHTML = ''; // Заодно останавливает видео
    });

    // Листание галереи с клавиатуры, где бы ни был фокус внутри окна (кроме полей ввода)
    modalEl.addEventListener('keydown', event => {
        const carousel = modalEl.querySelector('.carousel');
        if (!carousel || event.target.closest('input, textarea, select, [contenteditable]')) {
            return;
        }
        if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
            event.preventDefault();
            Carousel.getOrCreateInstance(carousel)[event.key === 'ArrowLeft' ? 'prev' : 'next']();
        }
    });
    return modalEl;
}

function setTitle(title, counter = '') {
    const titleEl = getModal().querySelector('.modal-title');
    titleEl.innerHTML = escapeHtml(title) + (counter ? ` <span class="lightbox-counter">${escapeHtml(counter)}</span>` : '');
    titleEl.classList.toggle('is-empty', !title && !counter);
}

function setSize(size) {
    const dialog = getModal().querySelector('.modal-dialog');
    SIZES.forEach(s => dialog.classList.remove(`modal-${s}`));
    if (SIZES.includes(size)) {
        dialog.classList.add(`modal-${size}`);
    }
}

const loadingHtml = () => '<div class="lightbox-loading"><div class="spinner-border text-secondary" role="status"><span class="visually-hidden">Загрузка…</span></div></div>';
const errorHtml = text => `<div class="alert alert-danger mb-0">${escapeHtml(text)}</div>`;

function imageHtml(url, alt) {
    return `<img src="${escapeHtml(url)}" alt="${escapeHtml(alt)}" class="lightbox-image">`;
}

function frameHtml(url) {
    return `<div class="ratio ratio-16x9"><iframe src="${escapeHtml(url)}" allow="autoplay; encrypted-media; fullscreen; picture-in-picture" allowfullscreen></iframe></div>`;
}

function showImageError(img) {
    img.replaceWith(Object.assign(document.createElement('div'), {
        className: 'alert alert-danger mb-0',
        textContent: 'Не удалось загрузить картинку',
    }));
}

function renderSingle(body, {url, type, title}, id) {
    switch (type) {
        case 'image': {
            body.innerHTML = imageHtml(url, title);
            body.querySelector('img').addEventListener('error', event => showImageError(event.target), {once: true});
            break;
        }
        case 'youtube':
            body.innerHTML = frameHtml(`https://www.youtube.com/embed/${url.match(YOUTUBE_URL)[1]}?autoplay=1`);
            break;
        case 'iframe':
            body.innerHTML = frameHtml(url);
            break;
        default:
            body.innerHTML = loadingHtml();
            fetch(url, {headers: {'X-Requested-With': 'XMLHttpRequest'}, credentials: 'same-origin'})
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}`);
                    }
                    return response.text();
                })
                .then(html => {
                    if (id === loadId) {
                        $(body).html(html); // jQuery, а не innerHTML: выполняет <script> из ответа (как .load() у ekko-lightbox)
                    }
                })
                .catch(() => {
                    if (id === loadId) {
                        body.innerHTML = errorHtml('Не удалось загрузить содержимое окна');
                    }
                });
    }
}

function renderGallery(body, items, index) {
    const id = `lightbox-carousel-${Date.now()}`;
    const controls = `
        <button class="carousel-control-prev" type="button" data-bs-target="#${id}" data-bs-slide="prev">
            <span class="lightbox-control" aria-hidden="true"><i class="bi bi-chevron-left"></i></span>
            <span class="visually-hidden">Предыдущая</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#${id}" data-bs-slide="next">
            <span class="lightbox-control" aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
            <span class="visually-hidden">Следующая</span>
        </button>`;
    body.innerHTML = `
        <div class="carousel slide lightbox-carousel" id="${id}">
            <div class="carousel-inner">
                ${items.map((item, i) => `
                    <div class="carousel-item${i === index ? ' active' : ''}">
                        <img data-src="${escapeHtml(item.url)}" alt="${escapeHtml(item.title)}" class="lightbox-image">
                    </div>`).join('')}
            </div>
            ${items.length > 1 ? controls : ''}
        </div>`;

    const carousel = body.querySelector('.carousel');
    const images = carousel.querySelectorAll('img');
    // Картинки грузятся по мере листания: текущая и соседние
    const loadAround = i => [i - 1, i, i + 1].forEach(n => {
        const img = images[(n + items.length) % items.length];
        if (img && !img.src) {
            img.addEventListener('error', () => showImageError(img), {once: true});
            img.src = img.dataset.src;
        }
    });
    const showInfo = i => setTitle(items[i].title, `${i + 1} / ${items.length}`);

    loadAround(index);
    showInfo(index);
    carousel.addEventListener('slide.bs.carousel', event => {
        loadAround(event.to);
        showInfo(event.to);
    });
    new Carousel(carousel, {interval: false, keyboard: false, touch: true}); // Клавиши обрабатывает само окно (см. getModal)
}

/**
 * Открыть окно
 * @param {Object} options
 * @param {string} options.url - адрес картинки, страницы или ролика
 * @param {string} [options.title] - заголовок окна
 * @param {string} [options.type] - image | ajax | iframe | youtube (по умолчанию определяется по адресу)
 * @param {string} [options.size] - sm | lg | xl | fullscreen
 * @param {Array<{url: string, title: string}>} [options.gallery] - галерея картинок, options.index - с какой начать
 */
function open(options) {
    const opts = {url: '', title: '', type: '', size: '', gallery: null, index: 0, ...options};
    const modal = getModal();
    const body = modal.querySelector('.modal-body');
    const id = ++loadId;
    const isGallery = Array.isArray(opts.gallery) && opts.gallery.length > 0;
    const type = isGallery ? 'image' : detectType(opts.url, opts.type);

    const oldCarousel = body.querySelector('.carousel');
    if (oldCarousel) {
        Carousel.getInstance(oldCarousel)?.dispose();
    }
    modal.classList.toggle('lightbox-modal-media', type !== 'ajax');
    setSize(opts.size || (type === 'ajax' ? '' : 'xl'));
    setTitle(opts.title);

    if (isGallery) {
        renderGallery(body, opts.gallery, Math.min(Math.max(opts.index, 0), opts.gallery.length - 1));
    } else {
        renderSingle(body, {...opts, type}, id);
    }
    Modal.getOrCreateInstance(modal).show();
    return modal;
}

function close() {
    if (modalEl) {
        Modal.getInstance(modalEl)?.hide();
    }
}

function openFromElement(el) {
    const url = el.dataset.remote || el.getAttribute('href') || '';
    const gallery = el.dataset.gallery;
    if (gallery) {
        const links = [...document.querySelectorAll(SELECTOR)].filter(link => link.dataset.gallery === gallery);
        return open({
            gallery: links.map(link => ({
                url: link.dataset.remote || link.getAttribute('href') || '',
                title: link.dataset.title || '',
            })),
            index: links.indexOf(el),
            size: el.dataset.size,
        });
    }
    return open({url, title: el.dataset.title || '', type: el.dataset.type || '', size: el.dataset.size || ''});
}

// Через jQuery, а не addEventListener: тогда окно открывается и от $(link).trigger('click'), которым пользуются старые скрипты
$(document).on('click', SELECTOR, function (event) {
    event.preventDefault();
    openFromElement(this);
});

const Lightbox = {open, close};
export default Lightbox;
