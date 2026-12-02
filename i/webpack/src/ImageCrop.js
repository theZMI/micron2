// Обрезка картинки - окно tpl/_crop_image.php (его открывает онлайн-загрузчик _ajax_upload). Замена Jcrop.
// Cropper.js 2 грузится отдельным файлом (dist/cropper.js) - только когда окно обрезки открыто.
//
// Разметка (её рисует tpl/_crop_image.php):
//   <form data-image-crop data-aspect-ratio="1.333" data-previews='[{"selector": ".is-photo-640x480-preview", "url": "…"}]'>
//       <img src="…" data-crop-image>
//   </form>
//   <script>ImageCrop.init('#id-формы')</script>
// В форму уходят x, y, w, h - в пикселях исходной картинки, сервер (src/_crop_image.php) режет по ним и пересоздаёт превью.
// После обрезки: картинкам из data-previews ставится новый src, на document - событие micron:image-cropped, окно закрывается.
import { Modal } from "bootstrap";

const MAX_HEIGHT_VH = 65; // Холст не выше 65% окна, чтобы кнопки под ним были видны

const HANDLES = ['n', 'e', 's', 'w', 'ne', 'nw', 'se', 'sw']
    .map(side => `<cropper-handle action="${side}-resize" theme-color="var(--bs-primary)"></cropper-handle>`)
    .join('');

// Холст в пропорциях картинки: картинка заполняет его целиком, поэтому min-inset="0" держит рамку в пределах картинки.
// Картинку двигать и масштабировать нельзя (у cropper-image нет translatable/scalable) - двигается только рамка
function template(width, height, aspectRatio) {
    const ratio = width / height;
    return `
        <cropper-canvas class="image-crop-canvas" background theme-color="var(--bs-primary)"
                        style="aspect-ratio: ${width} / ${height}; width: min(100%, ${(MAX_HEIGHT_VH * ratio).toFixed(3)}vh);">
            <cropper-image initial-fit="contain"></cropper-image>
            <cropper-shade hidden></cropper-shade>
            <cropper-handle action="select" plain></cropper-handle>
            <cropper-selection min-inset="0" ${aspectRatio > 0 ? `aspect-ratio="${aspectRatio}"` : ''} movable resizable keyboard outlined>
                <cropper-grid role="grid" bordered covered></cropper-grid>
                <cropper-crosshair centered></cropper-crosshair>
                <cropper-handle action="move" theme-color="rgba(255, 255, 255, 0.35)"></cropper-handle>
                ${HANDLES}
            </cropper-selection>
        </cropper-canvas>`;
}

const clamp = (value, min, max) => Math.min(Math.max(value, min), max);

function waitImage(img) {
    if (img.complete && img.naturalWidth) {
        return Promise.resolve(img);
    }
    return new Promise((resolve, reject) => {
        img.addEventListener('load', () => resolve(img), {once: true});
        img.addEventListener('error', () => reject(new Error('Не удалось загрузить картинку')), {once: true});
    });
}

function withVersion(url) {
    return url + (url.includes('?') ? '&' : '?') + 'v=' + Date.now();
}

function init(formOrSelector) {
    const form = typeof formOrSelector === 'string' ? document.querySelector(formOrSelector) : formOrSelector;
    if (!form || form.dataset.cropReady) {
        return;
    }
    form.dataset.cropReady = '1';

    const img = form.querySelector('[data-crop-image]');
    const submit = form.querySelector('[type="submit"]');
    const errorBox = form.querySelector('.image-crop-error');
    const aspectRatio = parseFloat(form.dataset.aspectRatio) || 0;
    const showError = text => {
        errorBox.textContent = text;
        errorBox.classList.toggle('d-none', !text);
    };
    let cropper = null;

    // Рамка (в координатах экрана) -> пиксели исходной картинки
    const getCropData = () => {
        const image = cropper.getCropperImage().getBoundingClientRect();
        const selection = cropper.getCropperSelection().getBoundingClientRect();
        if (!image.width || !selection.width || !selection.height) {
            return null;
        }
        const scale = img.naturalWidth / image.width;
        const x = clamp(Math.round((selection.left - image.left) * scale), 0, img.naturalWidth - 1);
        const y = clamp(Math.round((selection.top - image.top) * scale), 0, img.naturalHeight - 1);
        return {
            x,
            y,
            w: clamp(Math.round(selection.width * scale), 1, img.naturalWidth - x),
            h: clamp(Math.round(selection.height * scale), 1, img.naturalHeight - y),
        };
    };

    Promise.all([import(/* webpackChunkName: "cropper" */ "cropperjs"), waitImage(img)])
        .then(([{default: Cropper}]) => {
            cropper = new Cropper(img, {template: template(img.naturalWidth, img.naturalHeight, aspectRatio)});
            return cropper.getCropperImage().$ready();
        })
        .then(() => {
            fitToCanvas(cropper, aspectRatio);
            submit.disabled = false;
        })
        .catch(error => showError(error.message || 'Не удалось открыть обрезку'));

    form.addEventListener('submit', event => {
        event.preventDefault();
        const data = cropper && getCropData();
        if (!data) {
            showError('Выделите область, которую нужно оставить');
            return;
        }
        showError('');
        submit.disabled = true;
        const body = new FormData(form);
        Object.entries(data).forEach(([key, value]) => body.set(key, value));

        fetch(form.action, {method: 'POST', body, credentials: 'same-origin', headers: {'X-Requested-With': 'XMLHttpRequest'}})
            .then(response => response.text().then(text => {
                if (!response.ok || text.trim() !== '1') {
                    throw new Error('Не удалось обрезать картинку');
                }
            }))
            .then(() => {
                const previews = JSON.parse(form.dataset.previews || '[]');
                previews.forEach(({selector, url}) => {
                    document.querySelectorAll(selector).forEach(el => el.setAttribute('src', withVersion(url)));
                });
                document.dispatchEvent(new CustomEvent('micron:image-cropped', {
                    detail: {field: form.dataset.field, crop: data, previews},
                }));
                const modal = form.closest('.modal');
                if (modal) {
                    Modal.getInstance(modal)?.hide();
                }
            })
            .catch(error => {
                showError(error.message);
                submit.disabled = false;
            });
    });
}

// Картинка - во весь холст, рамка - по центру на 90%. Cropper.js 2 сам вписывает картинку только при загрузке и только
// если холст уже имеет размер (а он появляется не сразу: окно ещё открывается), поэтому делаем это сами - при первом
// ненулевом размере холста и при каждом изменении его ширины (поворот телефона, изменение окна браузера)
function fitToCanvas(cropper, aspectRatio) {
    const canvas = cropper.getCropperCanvas();
    const image = cropper.getCropperImage();
    const selection = cropper.getCropperSelection();
    let lastWidth = 0;

    const fitImage = () => {
        // Двигать и масштабировать картинку пользователю нельзя, поэтому разрешаем это на время подгонки
        image.translatable = true;
        image.scalable = true;
        image.$resetTransform();
        image.$center('contain');
        image.translatable = false;
        image.scalable = false;
    };

    const update = () => {
        // Размер холста бывает дробным (751.98 px), а Cropper.js сверяет рамку именно с ним - берём точный
        const {width, height} = canvas.getBoundingClientRect();
        if (!width || !height || width === lastWidth) {
            return;
        }
        fitImage();
        let x, y, w, h;
        if (lastWidth && selection.width && selection.height) {
            // Ширина изменилась: та же рамка в новом масштабе
            const k = width / lastWidth;
            w = Math.min(selection.width * k, Math.floor(width));
            h = Math.min(selection.height * k, Math.floor(height));
            x = clamp(selection.x * k, 0, width - w);
            y = clamp(selection.y * k, 0, height - h);
        } else {
            w = width * .9;
            h = height * .9;
            if (aspectRatio > 0) {
                w / h > aspectRatio ? w = h * aspectRatio : h = w / aspectRatio;
            }
            x = (width - w) / 2;
            y = (height - h) / 2;
        }
        // Округляем внутрь, иначе рамка может выйти за холст на долю пикселя и Cropper.js её не примет (min-inset="0")
        selection.$change(Math.ceil(x), Math.ceil(y), Math.floor(w), Math.floor(h));
        lastWidth = width;
    };

    update();
    new ResizeObserver(update).observe(canvas);
    stickToEdges(selection, canvas);
}

// Рамка не выходит за картинку (min-inset="0"), но Cropper.js просто отклоняет шаг, который вывел бы её за край:
// при быстром движении мышью рамка останавливается, не дойдя до края. Вместо этого прижимаем её к краю вплотную
function stickToEdges(selection, canvas) {
    const change = selection.$change;
    selection.$change = function (x, y, width = this.width, height = this.height, ...rest) {
        change.call(this, x, y, width, height, ...rest);
        if (!this.$insetRejected) {
            return this;
        }
        const {width: cw, height: ch} = canvas.getBoundingClientRect(); // Точный (дробный) размер, как у Cropper.js
        if (width === this.width && height === this.height) {
            // Перемещение: прижимаем по каждой оси отдельно, вдоль края рамка продолжает двигаться
            const maxX = Math.floor(cw - width);
            const maxY = Math.floor(ch - height);
            return change.call(this, clamp(Math.round(x), 0, maxX), clamp(Math.round(y), 0, maxY), width, height, ...rest);
        }
        // Изменение размера: самая близкая к желаемой рамка, которая ещё помещается (делением отрезка пополам)
        const from = [this.x, this.y, this.width, this.height];
        const to = [x, y, width, height];
        const at = t => to.map((value, i) => Math.round(from[i] + (value - from[i]) * t));
        const ratio = rest[0] ?? this.aspectRatio;
        const fits = ([px, py, pw, ph]) => {
            if (ratio > 0) { // Cropper.js сам подгонит размер под пропорции (как getAdjustedSizes(..., 'cover')) - проверяем уже его
                ph * ratio < pw ? ph = Math.round(pw / ratio) : pw = Math.round(ph * ratio);
            }
            return px >= 0 && py >= 0 && px + pw <= cw && py + ph <= ch;
        };
        let lo = 0;
        let hi = 1;
        for (let i = 0; i < 12; i++) {
            const t = (lo + hi) / 2;
            fits(at(t)) ? lo = t : hi = t;
        }
        return lo > 0 ? change.call(this, ...at(lo), ...rest) : this;
    };
}

const ImageCrop = {init};
export default ImageCrop;
