<div class="shop-page">
    <?php if (empty($products)): ?>
        <div class="empty-state">
            <i class="bi bi-heart"></i>
            <p>Здесь будут товары, которые вы отметите сердечком</p>
            <a href="<?= SiteRoot('shop') ?>" class="btn btn-primary btn-min-width">В каталог<i class="bi bi-chevron-right"></i></a>
        </div>
    <?php else: ?>
        <?php if (!IS_USER_AUTH): ?>
            <p class="text-secondary small"><a href="<?= SiteRoot('user/login&back_url=' . urlencode(SiteRoot('shop/favorites'))) ?>" class="link-dark">Войдите</a>, чтобы избранное сохранилось на всех устройствах</p>
        <?php endif ?>
        <div class="product-grid product-grid-wide">
            <?php foreach ($products as $product): ?>
                <?php IncludeCom('shop/_product_card', ['product' => $product]) ?>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</div>