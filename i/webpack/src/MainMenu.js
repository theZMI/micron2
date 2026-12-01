export default class {
    MENU_SELECTOR = '#navbarMainMenu';

    movePage() {
        let menu = $(this.MENU_SELECTOR);
        $(window).scrollTop() > 1
            ? menu.addClass('menu-in-move')
            : menu.removeClass('menu-in-move');
    }

    clickByToggleButton() {
        let menu = $(this.MENU_SELECTOR);
        $(this.MENU_SELECTOR + 'ToggleButton').hasClass('collapsed')
            ? menu.removeClass('menu-is-open')
            : menu.addClass('menu-is-open');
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

    searchPanelToggleButton() {
        $(this.MENU_SELECTOR + ' .search-panel-button-toggle').on(
            'click',
            () => {
                let searchPanel = $('.search-panel');
                let otherMenus = $('.menu-left-part, .menu-right-part');
                let isSearchPanelOpen = searchPanel.is(':visible');

                if (isSearchPanelOpen) {
                    searchPanel
                        .fadeOut(
                            'normal',
                            () => {
                                otherMenus.fadeIn();
                            }
                        ).animate({
                        padding: "0.5rem"
                    });
                    $(this.MENU_SELECTOR).removeClass('menu-is-open');
                } else {
                    otherMenus.fadeOut(
                        'normal',
                        () => {
                            searchPanel
                                .removeClass('d-none')
                                .show()
                                .animate({
                                    opacity: 1,
                                    width: "100%",
                                    padding: "5rem 0.5rem"
                                })
                                .find('input').trigger('focus');
                        }
                    );
                    $(this.MENU_SELECTOR).addClass('menu-is-open');
                }

            }
        )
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

            this.searchPanelToggleButton();
        });
    }
}