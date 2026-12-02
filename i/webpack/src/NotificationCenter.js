// Центр уведомлений: колокольчик со счётчиком и offcanvas-панель (как меню в личном кабинете).
// Данные отдаёт /_notifications (src/_notifications.php), отметки о прочтении — POST туда же.
// Плашки о новых уведомлениях показывает общий модуль Notifications (i/webpack/src/Notifications.js).

const POLL_INTERVAL = 60000; // раз в минуту, скрытую вкладку не опрашиваем

function timeAgo(timestamp) {
    const seconds = Math.max(0, Math.floor(Date.now() / 1000) - timestamp);
    if (seconds < 60) return 'только что';
    const minutes = Math.floor(seconds / 60);
    if (minutes < 60) return minutes + ' мин назад';
    const hours = Math.floor(minutes / 60);
    if (hours < 24) return hours + ' ч назад';
    const days = Math.floor(hours / 24);
    return days === 1 ? 'вчера' : days + ' дн назад';
}

function plural(count, one, few, many) {
    const mod10 = count % 10;
    const mod100 = count % 100;
    if (mod10 === 1 && mod100 !== 11) return one;
    if (mod10 >= 2 && mod10 <= 4 && (mod100 < 12 || mod100 > 14)) return few;
    return many;
}

export default class NotificationCenter {
    constructor() {
        this.panel = document.getElementById('notifPanel');
        if (!this.panel) {
            return;
        }

        this.url = this.panel.dataset.notifUrl || '/_notifications';
        this.list = this.panel.querySelector('[data-notif-list]');
        this.empty = this.panel.querySelector('[data-notif-empty]');
        this.summary = this.panel.querySelector('[data-notif-summary]');
        this.head = this.panel.querySelector('[data-notif-head]');
        this.badges = document.querySelectorAll('[data-notif-count]');
        this.readAllButton = this.panel.querySelector('[data-notif-read-all]');
        this.lastUnread = null;

        // Панель открывает Bootstrap (data-bs-toggle="offcanvas" у колокольчика):
        // обновляем список каждый раз, когда её показали
        this.panel.addEventListener('shown.bs.offcanvas', () => this.load());

        if (this.readAllButton) {
            this.readAllButton.addEventListener('click', () => this.markAll());
        }

        this.load();
        setInterval(() => {
            if (!document.hidden) {
                this.load();
            }
        }, POLL_INTERVAL);
    }

    request(data = null) {
        return fetch(this.url, {
            method: data ? 'POST' : 'GET',
            body: data,
            headers: {'X-Requested-With': 'XMLHttpRequest'},
            credentials: 'same-origin',
        })
            .then((response) => response.json())
            .then((json) => (json && json.is_success ? json.data : null))
            .catch(() => null);
    }

    load() {
        return this.request().then((data) => {
            if (!data) {
                return;
            }

            // Новые уведомления между опросами - плашка общего модуля
            if (this.lastUnread !== null && data.unread > this.lastUnread && window.Notifications) {
                window.Notifications.info('Новое уведомление', {
                    message: 'Откройте колокольчик в шапке',
                    timeout: 6000,
                });
            }
            this.lastUnread = data.unread;

            this.render(data.items || []);
            this.updateBadge(data.unread || 0);
        });
    }

    updateBadge(count) {
        this.badges.forEach((badge) => {
            badge.textContent = count > 99 ? '99+' : String(count);
            badge.classList.toggle('d-none', !count);
        });

        if (this.summary) {
            this.summary.textContent = count
                ? count + ' ' + plural(count, 'непрочитанное', 'непрочитанных', 'непрочитанных')
                : 'Всё прочитано';
        }
    }

    render(items) {
        if (!this.list) {
            return;
        }

        this.list.innerHTML = '';

        // Нет уведомлений - показываем пустое состояние с колокольчиком, счётчики и «Прочитать все» прячем
        if (this.head) {
            this.head.hidden = !items.length;
        }

        if (!items.length) {
            if (this.empty) {
                this.empty.hidden = false;
            }
            return;
        }

        if (this.empty) {
            this.empty.hidden = true;
        }

        items.forEach((item) => {
            const link = document.createElement('a');
            const isSafeLink = typeof item.link === 'string' && (item.link === '' || item.link.startsWith('/'));
            link.className = 'notif-item' + (item.is_read ? '' : ' is-unread');
            link.href = isSafeLink && item.link ? item.link : '#';

            const icon = document.createElement('span');
            icon.className = 'notif-item-icon';
            icon.innerHTML = '<i class="bi ' + (item.icon || 'bi-bell') + '" aria-hidden="true"></i>';

            const body = document.createElement('span');
            body.className = 'notif-item-body';

            const title = document.createElement('span');
            title.className = 'notif-item-title';
            title.textContent = item.title || 'Уведомление';
            body.appendChild(title);

            if (item.message) {
                const text = document.createElement('span');
                text.className = 'notif-item-text';
                text.textContent = item.message;
                body.appendChild(text);
            }

            const time = document.createElement('span');
            time.className = 'notif-item-time';
            time.textContent = timeAgo(item.create_time);
            body.appendChild(time);

            link.appendChild(icon);
            link.appendChild(body);

            if (!item.is_read) {
                const dot = document.createElement('span');
                dot.className = 'notif-item-dot';
                link.appendChild(dot);
            }

            link.addEventListener('click', () => {
                if (!item.is_read) {
                    const data = new FormData();
                    data.append('a', 'read');
                    data.append('id', item.id);
                    this.request(data);
                }
            });

            this.list.appendChild(link);
        });
    }

    markAll() {
        const data = new FormData();
        data.append('a', 'read_all');
        this.request(data).then((result) => {
            if (result) {
                this.render(result.items || []);
                this.updateBadge(result.unread || 0);
                this.lastUnread = result.unread || 0;
            }
        });
    }
}