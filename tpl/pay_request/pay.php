<div class="container my-4" style="max-width: 640px;">
    <?= $msg ?>
    <?php IncludeCom('pay_request/_summary', ['request' => $request]) ?>

    <form action="<?= GetCurUrl() ?>" method="post" class="d-flex flex-wrap gap-2 align-items-center">
        <input type="hidden" name="is_set" value="1">
        <button type="submit" class="btn btn-primary btn-lg rounded-pill px-4">
            <i class="bi bi-credit-card pe-2"></i>Перейти к оплате
        </button>
        <a href="<?= SiteRoot() ?>" class="btn btn-link">Отмена</a>
    </form>

    <p class="text-secondary small mt-3 mb-0">
        Оплата картой или по СБП. После оплаты вернём вас на страницу заявки и пришлём подтверждение на e-mail.
    </p>
</div>
