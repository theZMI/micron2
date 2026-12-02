<?php if (IS_USER_AUTH): ?>
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasUserMenu" aria-labelledby="offcanvasUserMenuLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasUserMenuLabel"><?= $g_user->full_name ?: $g_user->email ?></h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Закрыть"></button>
        </div>
        <div class="offcanvas-body">
            <nav class="offcanvas-menu-list">
                <?php foreach ($userMenu as $item): ?>
                    <a href="<?= $item['link'] ?>"><?= $item['name'] ?></a>
                <?php endforeach ?>
            </nav>
        </div>
    </div>
<?php endif ?>
<?php ob_start(); IncludeCom('_main_tpl/theme_switch'); $themeSwitch = ob_get_clean() ?>
<?php IncludeCom('_dev/menu', ['logo' => $logo, 'menu' => $menu, 'rightMenu' => $rightMenu, 'incSearch' => IsCatalogActive(), 'searchSuggestUrl' => SiteRoot('shop/suggest'), 'mobileIcons' => $mobileIcons, 'afterRight' => $themeSwitch]) ?>

<?php if (IsCatalogActive()): // Без каталога не нужны ни быстрый просмотр, ни корзина с уведомлениями ?>
<!-- Быстрый просмотр товара (заполняется из JS, см. i/webpack/src/shop.js) -->
<div class="modal fade" id="quickViewModal" data-url="<?= SiteRoot('shop/quick_view') ?>" tabindex="-1" aria-label="Быстрый просмотр" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <button type="button" class="btn-close quick-view-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            <div class="modal-body" data-quick-view-body></div>
        </div>
    </div>
</div>
<?php endif ?>

<?php // Панель центра уведомлений (наполняет i/webpack/src/NotificationCenter.js) ?>
<?php if (IS_USER_AUTH): ?>
    <div class="offcanvas offcanvas-end notif-offcanvas" tabindex="-1" id="notifPanel" data-notif-panel data-notif-url="<?= SiteRoot('_notifications') ?>" aria-labelledby="notifPanelLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="notifPanelLabel">Уведомления</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Закрыть"></button>
        </div>
        <div class="offcanvas-body">
            <div class="notif-panel-head" data-notif-head>
                <span class="text-secondary small" data-notif-summary></span>
                <button type="button" class="notif-panel-read" data-notif-read-all>Прочитать все</button>
            </div>
            <div class="notif-panel-list" data-notif-list></div>
            <div class="notif-panel-empty" data-notif-empty hidden>
                <span class="notif-panel-empty-icon"><i class="bi bi-bell" aria-hidden="true"></i></span>
                <p class="notif-panel-empty-title">Нет уведомлений</p>
            </div>
        </div>
    </div>
<?php endif ?>

<?php // Затемнение под панелью поиска: вне шапки, иначе backdrop-filter шапки превращает fixed в 70-пиксельную полосу ?>
<?php if (IsCatalogActive()): ?>
    <div class="search-backdrop" data-search-backdrop hidden></div>
<?php endif ?>

<?php // Поиск: панель под шапкой (вне шапки, иначе вложенный backdrop-filter не размывает страницу) ?>
<?php if (IsCatalogActive()): ?>
    <div class="search-panel" data-search-panel>
        <div class="container">
            <form action="<?= SiteRoot('shop') ?>" method="get" role="search" data-search-suggest="<?= SiteRoot('shop/suggest') ?>">
                <div class="search-panel-field">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input type="search" name="q" class="form-control" placeholder="Что хотите найти?" value="<?= Get('q', '') ?>" aria-label="Поиск" autocomplete="off"/>
                    <button type="button" class="search-panel-close" data-search-close aria-label="Закрыть поиск"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
                </div>
            </form>
        </div>
    </div>
<?php endif ?>

<?php // Уведомления сайта: контейнер есть всегда, плашки показывает i/webpack/src/Notifications.js ?>
<div class="notifications" data-notifications
     data-cart-url="<?= SiteRoot('shop/cart') ?>"
     data-favorites-url="<?= SiteRoot('shop/favorites') ?>"
     data-compare-url="<?= SiteRoot('shop/compare') ?>"></div>