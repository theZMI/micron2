// Уведомления сайта (всплывающие плашки). Магазин, чаты и любая другая логика зовут:
//   Notifications.success('Добавлено в корзину', { action: { text: 'Оформить', href: '/shop/cart' } })
//   Notifications.show({ title: 'Сообщение', message: 'Текст', type: 'info', timeout: 6000 })
// Контейнер создаётся сам, поэтому модуль работает на любой странице.

const ICONS = {
    success: 'bi-check2-circle',
    error: 'bi-exclamation-octagon',
    warning: 'bi-exclamation-triangle',
    info: 'bi-info-circle',
};

const MAX_VISIBLE = 4;
const DEFAULT_TIMEOUT = 5000;

function container() {
    let box = document.querySelector('[data-notifications]');
    if (!box) {
        box = document.createElement('div');
        box.className = 'notifications';
        box.setAttribute('data-notifications', '');
        box.setAttribute('aria-live', 'polite');
        box.setAttribute('aria-atomic', 'false');
        document.body.appendChild(box);
    }
    return box;
}

function build(options) {
    const type = ICONS[options.type] ? options.type : 'info';
    const timeout = options.sticky ? 0 : parseInt(options.timeout, 10) || DEFAULT_TIMEOUT;

    const el = document.createElement('div');
    el.className = 'notice notice--' + type;
    el.setAttribute('role', type === 'error' ? 'alert' : 'status');

    const icon = document.createElement('span');
    icon.className = 'notice-icon';
    icon.innerHTML = '<i class="bi ' + (options.icon || ICONS[type]) + '" aria-hidden="true"></i>';

    const content = document.createElement('div');
    content.className = 'notice-content';

    if (options.title) {
        const title = document.createElement('p');
        title.className = 'notice-title';
        title.textContent = options.title;
        content.appendChild(title);
    }

    const text = document.createElement('div');
    text.className = 'notice-text';
    // message - HTML: вызывающий код экранирует данные сам (как в магазине: escapeHtml + ссылки)
    text.innerHTML = options.message || '';
    content.appendChild(text);

    if (options.action && options.action.text) {
        const action = document.createElement('a');
        action.className = 'notice-action';
        action.href = options.action.href || '#';
        action.innerHTML = options.action.text + ' <i class="bi bi-arrow-right" aria-hidden="true"></i>';
        content.appendChild(action);
    }

    const close = document.createElement('button');
    close.type = 'button';
    close.className = 'notice-close';
    close.setAttribute('aria-label', 'Закрыть уведомление');
    close.innerHTML = '<i class="bi bi-x-lg" aria-hidden="true"></i>';

    el.appendChild(icon);
    el.appendChild(content);
    el.appendChild(close);

    let progress = null;
    if (timeout > 0) {
        progress = document.createElement('span');
        progress.className = 'notice-progress';
        progress.style.setProperty('--notice-timeout', timeout + 'ms');
        el.appendChild(progress);
    }

    return { el, close, progress };
}

export default class Notifications {
    static show(options = {}) {
        const box = container();
        const { el, close, progress } = build(options);

        box.appendChild(el);
        // Больше MAX_VISIBLE одновременно не держим: старые уезжают
        while (box.children.length > MAX_VISIBLE) {
            box.firstElementChild.remove();
        }

        const hide = () => {
            el.classList.add('notice--leaving');
            setTimeout(() => el.remove(), 220);
        };

        close.addEventListener('click', hide);
        if (progress) {
            progress.addEventListener('animationend', hide);
        }

        return el;
    }

    // Первый аргумент — заголовок, в options можно передать message (текст под ним), action, timeout и т.д.
    static success(title, options = {}) {
        return Notifications.show({ ...options, title, type: 'success' });
    }

    static error(title, options = {}) {
        return Notifications.show({ ...options, title, type: 'error', timeout: options.timeout || 7000 });
    }

    static warning(title, options = {}) {
        return Notifications.show({ ...options, title, type: 'warning' });
    }

    static info(title, options = {}) {
        return Notifications.show({ ...options, title, type: 'info' });
    }

    static clear() {
        const box = document.querySelector('[data-notifications]');
        if (box) {
            box.innerHTML = '';
        }
    }
}