<nav class="navbar navbar-expand-lg navbar-light bg-light" id="navbarMainMenu">
    <div class="<?= $w100 ? 'container-fluid' : 'container' ?>">
        <?php if (!empty($logo)): ?>
            <a class="navbar-brand <?= $logo['css'] ?>" href="<?= $logo['link'] ?>" title="<?= $logo['title'] ?>">
                <?= $logo['logo'] ?>
            </a>
        <?php endif ?>
        <?php if (!empty($mobileIcons)): ?>
            <div class="navbar-mobile-icons d-lg-none ms-auto"><?= $mobileIcons ?></div>
        <?php endif ?>
        <?php // На телефоне кнопка открывает полноэкранное меню (site-mobile-menu ниже), на компьютере сворачивает обычное ?>
        <button class="navbar-toggler" type="button" data-site-menu-toggle aria-controls="siteMobileMenu" aria-expanded="false" aria-label="Меню" id="navbarMainMenuToggleButton">
            <span class="site-menu-icon site-menu-icon-open"><i class="bi bi-list"></i></span>
            <span class="site-menu-icon site-menu-icon-close"><i class="bi bi-x-lg"></i></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMainMenuContent">
            <?php IncludeCom('_dev/menu/sub_menu', ['menu' => $menu, 'css' => 'me-auto menu-left-part']) ?>
            <?php if ($incSearch): ?>
                <form class="d-none search-panel" action="<?= $searchUrl ?>" method="get" role="search"<?= !empty($searchSuggestUrl) ? ' data-search-suggest="' . $searchSuggestUrl . '"' : '' ?>>
                    <div class="d-block d-lg-none mt-5"></div>
                    <div class="input-group">
                        <input type="search" name="q" class="form-control" placeholder="Что хотите найти?" value="<?= Get('q', '') ?>" aria-label="Поиск" autocomplete="off"/>
                        <span class="input-group-text search-panel-button-toggle rounded-pill"><i class="bi bi-x-lg"></i></span>
                    </div>
                    <div class="d-block d-lg-none mt-5"></div>
                </form>
            <?php endif ?>
            <?php IncludeCom('_dev/menu/sub_menu', ['menu' => $rightMenu, 'css' => 'navbar-nav-right mr-auto menu-right-part']) ?>
            <?php if (!empty($afterRight)): ?>
                <div class="navbar-after-right d-none d-lg-flex align-items-center"><?= $afterRight ?></div>
            <?php endif ?>
        </div>
    </div>
</nav>

<?php // Полноэкранное меню для телефона: крупные пункты с номерами, как на itkd.
// Живёт вне .navbar: у шапки backdrop-filter, а он ломает fixed-потомков ?>
<div id="siteMobileMenu" class="site-mobile-menu d-lg-none" hidden>
    <?php if ($incSearch): ?>
        <form class="site-mobile-menu-search" action="<?= $searchUrl ?>" method="get" role="search">
            <i class="bi bi-search" aria-hidden="true"></i>
            <input type="search" name="q" class="form-control" placeholder="Поиск по каталогу" aria-label="Поиск" autocomplete="off" value="<?= Get('q', '') ?>"/>
        </form>
    <?php endif ?>

    <nav class="site-mobile-menu-nav" aria-label="Меню сайта">
        <?php $menuNum = 0; ?>
        <?php foreach ($menu as $item): ?>
            <a href="<?= $item['link'] ?>" class="site-mobile-menu-link<?= str_contains((string)($item['css'] ?? ''), 'active') ? ' active' : '' ?>">
                <span class="site-mobile-menu-num"><?= sprintf('%02d', ++$menuNum) ?></span>
                <span class="site-mobile-menu-label"><?= $item['name'] ?></span>
            </a>
        <?php endforeach ?>
    </nav>

    <?php
    // Иконки справа (поиск, избранное, корзина, кабинет) - строками внизу.
    // Пункт «Поиск» из меню пропускаем: в этом меню есть настоящее поле поиска
    $mobileActions = array_filter($rightMenu, function ($item) {
        return !str_starts_with((string)($item['link'] ?? ''), 'javascript:') && !str_contains((string)($item['css'] ?? ''), 'd-none');
    });
    ?>
    <?php if ($mobileActions): ?>
        <div class="site-mobile-menu-actions">
            <?php foreach ($mobileActions as $item): ?>
                <a href="<?= $item['link'] ?>" class="site-mobile-menu-action" <?= $item['html'] ?? '' ?>>
                    <?= $item['name'] ?>
                </a>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</div>
