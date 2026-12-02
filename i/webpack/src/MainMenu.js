export default class {
    MENU_SELECTOR = '#navbarMainMenu';

    movePage() {
        let menu = $(this.MENU_SELECTOR);
        $(window).scrollTop() > 1
            ? menu.addClass('menu-in-move')
            : menu.removeClass('menu-in-move');
    }

    // Высота шапки в CSS-переменную: её используют лендинг (свечение под шапкой) и полноэкранное меню
    setMenuHeight() {
        let menu = document.querySelector(this.MENU_SELECTOR);
        if (menu) {
            document.documentElement.style.setProperty('--site-menu-h', menu.offsetHeight + 'px');
        }
    }

    // Полноэкранное меню на телефоне: кнопка-бургер превращается в крестик, страница не прокручивается
    siteMobileMenu() {
        let menu = document.getElementById('siteMobileMenu');
        let toggles = document.querySelectorAll('[data-site-menu-toggle]');

        if (!menu) {
            return;
        }

        let navbar = document.querySelector(this.MENU_SELECTOR);

        let setMenu = (open) => {
            menu.hidden = !open;
            document.documentElement.classList.toggle('site-menu-open', open);
            // У открытого меню шапка становится стеклом
            if (navbar) {
                navbar.classList.toggle('menu-is-open', open);
            }
            toggles.forEach((toggle) => toggle.setAttribute('aria-expanded', open ? 'true' : 'false'));
        };

        toggles.forEach((toggle) => {
            toggle.addEventListener('click', () => setMenu(menu.hidden));
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !menu.hidden) {
                setMenu(false);
            }
        });

        menu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setMenu(false));
        });

        // На компьютере меню не нужно: закрываем при переходе на широкий экран
        let desktop = window.matchMedia('(min-width: 992px)');
        let closeOnDesktop = (event) => {
            if (event.matches) {
                setMenu(false);
            }
        };
        if (desktop.addEventListener) {
            desktop.addEventListener('change', closeOnDesktop);
        } else {
            desktop.addListener(closeOnDesktop);
        }
    }

    // Поиск: панель под шапкой открывается CSS-классом, без пошаговых анимаций jQuery
    searchPanel() {
        let panel = document.querySelector('[data-search-panel]');
        let toggles = document.querySelectorAll('.search-panel-button-toggle');

        if (!panel || !toggles.length) {
            return;
        }

        let input = panel.querySelector('input[name=q]');
        let closeButton = panel.querySelector('[data-search-close]');
        let backdrop = document.querySelector('[data-search-backdrop]');
        let isOpen = () => panel.classList.contains('is-open');

        let navbar = document.querySelector(this.MENU_SELECTOR);

        let open = () => {
            panel.classList.add('is-open');
            // Шапка тоже становится стеклом: панель поиска выглядит её продолжением
            if (navbar) {
                navbar.classList.add('search-opened');
            }
            // На телефоне под панелью затемняем страницу (на компьютере подложка скрыта стилями)
            if (backdrop) {
                backdrop.hidden = false;
            }
            toggles.forEach((toggle) => toggle.setAttribute('aria-expanded', 'true'));
            if (input) {
                setTimeout(() => input.focus(), 80);
            }
        };

        let close = () => {
            panel.classList.remove('is-open');
            if (navbar) {
                navbar.classList.remove('search-opened');
            }
            if (backdrop) {
                backdrop.hidden = true;
            }
            toggles.forEach((toggle) => toggle.setAttribute('aria-expanded', 'false'));
        };

        toggles.forEach((toggle) => {
            toggle.addEventListener('click', (event) => {
                event.preventDefault();
                isOpen() ? close() : open();
            });
        });

        if (closeButton) {
            closeButton.addEventListener('click', close);
        }

        if (backdrop) {
            backdrop.addEventListener('click', close);
        }

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && isOpen()) {
                close();
            }
        });

        document.addEventListener('click', (event) => {
            let insideToggle = Array.prototype.some.call(toggles, (toggle) => toggle.contains(event.target));
            if (isOpen() && !panel.contains(event.target) && !insideToggle) {
                close();
            }
        });
    }

    init() {
        $(() => {
            $(window).on(
                'scroll touchstart touchmove touchend',
                () => {
                    this.movePage();
                }
            );
            this.movePage();

            this.setMenuHeight();
            this.siteMobileMenu();
            $(window).on('resize', () => this.setMenuHeight());
            $(window).on('load', () => this.setMenuHeight());

            this.searchPanel();
        });
    }
}