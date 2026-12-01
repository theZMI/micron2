<div class="cabinet-cards">
    <section class="cabinet-card">
        <span class="cabinet-card-icon"><i class="bi bi-person"></i></span>
        <h2><?= htmlspecialchars((string)($g_user->full_name ?: $g_user->login)) ?></h2>
        <p class="text-secondary mb-0"><?= htmlspecialchars((string)$g_user->email) ?></p>
        <a class="cabinet-card-link" href="<?= SiteRoot('user/settings') ?>">Настройки <i class="bi bi-arrow-right"></i></a>
    </section>

    <?php if (IsCatalogActive()): ?>
        <section class="cabinet-card">
            <span class="cabinet-card-icon"><i class="bi bi-bag"></i></span>
            <h2>Заказы</h2>
            <p class="text-secondary mb-0">История заказов и их статусы.</p>
            <a class="cabinet-card-link" href="<?= SiteRoot('user/orders') ?>">Открыть <i class="bi bi-arrow-right"></i></a>
        </section>
    <?php endif ?>

    <section class="cabinet-card">
        <span class="cabinet-card-icon"><i class="bi bi-box-arrow-right"></i></span>
        <h2>Выход</h2>
        <p class="text-secondary mb-0">Завершить сеанс на этом устройстве.</p>
        <a class="cabinet-card-link" href="<?= SiteRoot('user/logout') ?>">Выйти <i class="bi bi-arrow-right"></i></a>
    </section>
</div>
