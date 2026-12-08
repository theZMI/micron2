<!doctype html>
<html lang="<?= LANG ?>" dir="ltr" data-bs-theme="dark"<?= $htmlAttrs ?>>
<head>
    <?php IncludeCom('_main_tpl/theme_init') ?>
    <?php IncludeCom('_common_head') ?>
    <?php IncludeCom('_dev/pwa') // PWA: мета-теги приложения и регистрация service worker (manifest.json - в _common_head) ?>

    <!-- SEO -->
    <title><?= L('m_title') ?></title>
    <meta name="apple-mobile-web-app-title" content="<?= L('m_shortTitle') ?>"/>
    <?php if (!empty(L('m_description'))): ?>
        <meta name="description" content="<?= L('m_description') ?>"/>
    <?php endif ?>
    <?php if (!empty(L('m_keyWords'))): ?>
        <meta name="keywords" content="<?= L('m_keyWords') ?>"/>
    <?php endif ?>

    <!-- View at mobile devices -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no"/>
    <meta name="MobileOptimized" content="400"/>
    <meta name="HandheldFriendly" content="true"/>

    <?php IncludeCom('_seo') ?>

    <!-- Пропорция картинок товаров (Config('shop')['image_ratio']) - для каталога, карточки, корзины (i/scss/shop.scss) -->
    <?php [$shopImageW, $shopImageH] = Config('shop')['image_ratio'] ?>
    <style>:root { --shop-image-w: <?= (int)$shopImageW ?>; --shop-image-h: <?= (int)$shopImageH ?>; }</style>
</head>
<body class="d-flex flex-column">
<?php IncludeCom('_dev/network_status') // Индикатор сети: service worker сообщает ему о загрузке/ошибке (i/webpack/src/... network_status) ?>
<div id="wrapper" class="d-flex flex-column flex-grow-1">
    <?php IncludeCom('_main_tpl/menu') ?>
    <?php if (Config('is_full_width_page')): // Страница со своей сеткой: сейчас так выводится только главная (полноэкранный первый экран + свои секции) ?>
        <div class="d-flex flex-column flex-grow-1">
            <?= $content ?>
        </div>
    <?php else: // Все остальные страницы: одна оболочка — шапка, ширина 1180, типографика ?>
        <div class="lp-page">
            <?php if (empty($pageHeader)): // у страницы нет шапки - крошки выводим отдельно, над контентом ?>
                <div class="container"><?php IncludeCom('_main_tpl/breadcrumb') ?></div>
            <?php endif ?>
            <?php IncludeCom('_main_tpl/page_header', $pageHeader ?? []) ?>
            <section class="lp-section page-section">
                <div class="container page-content">
                    <?= $content ?>
                </div>
            </section>
        </div>
    <?php endif ?>
</div>
<?php IncludeCom('_main_tpl/footer') ?>
</body>
</html>