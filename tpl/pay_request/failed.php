<div class="container my-5 text-center" style="max-width: 640px;">
    <i class="bi bi-x-circle-fill text-danger" style="font-size: 64px;"></i>
    <p class="text-secondary mt-3 mb-3">Банк не подтвердил оплату. Можно попробовать ещё раз.</p>

    <?php IncludeCom('pay_request/_summary', ['request' => $request]) ?>

    <a href="<?= htmlspecialchars($request->url('pay_request/pay')) ?>" class="btn btn-primary rounded-pill">
        <i class="bi bi-arrow-clockwise pe-2"></i>Попробовать снова
    </a>
    <a href="<?= SiteRoot() ?>" class="btn btn-link">На главную</a>
</div>
