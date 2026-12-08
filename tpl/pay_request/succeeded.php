<div class="container my-5 text-center" style="max-width: 640px;">
    <i class="bi bi-check-circle-fill text-success" style="font-size: 64px;"></i>
    <p class="text-secondary mt-3 mb-3">Спасибо! Подтверждение отправили на <?= htmlspecialchars($request->customer_email) ?>.</p>

    <?php IncludeCom('pay_request/_summary', ['request' => $request]) ?>

    <a href="<?= SiteRoot() ?>" class="btn btn-primary rounded-pill">На главную</a>
</div>
