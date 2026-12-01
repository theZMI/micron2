<?php // Внутренний шаблон кабинета: навигация по разделам + контент страницы.
// Навигацию показываем только вошедшему пользователю (страницы входа и регистрации тоже проходят через /user/*) ?>
<?php
$cabinetNav = [];
if (IS_USER_AUTH) {
    $cabinetNav = [
        ['link' => SiteRoot('user/dashboard'), 'name' => 'Главная'],
        ['link' => SiteRoot('user/settings'), 'name' => 'Настройки'],
    ];
    if (IsCatalogActive()) {
        $cabinetNav[] = ['link' => SiteRoot('user/orders'), 'name' => 'Заказы'];
    }
}
// Сравниваем только путь: в текущей ссылке могут быть GET-параметры
$cabinetCurrent = parse_url(GetCurUrl(), PHP_URL_PATH);
?>
<div class="user-cabinet-wrapper d-flex flex-column flex-grow-1">
    <?php if ($cabinetNav): ?>
        <nav class="cabinet-nav" aria-label="Разделы кабинета">
            <?php foreach ($cabinetNav as $item): ?>
                <a href="<?= $item['link'] ?>" class="cabinet-nav-link<?= parse_url($item['link'], PHP_URL_PATH) === $cabinetCurrent ? ' active' : '' ?>"><?= $item['name'] ?></a>
            <?php endforeach ?>
            <a href="<?= SiteRoot('user/logout') ?>" class="cabinet-nav-link cabinet-nav-exit">Выход</a>
        </nav>
    <?php endif ?>

    <?= $content ?>
</div>