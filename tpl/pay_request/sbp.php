<div class="container my-4 text-center" style="max-width: 640px;">
    <?= $msg ?? '' ?>
    <?php IncludeCom('pay_request/_summary', ['request' => $request]) ?>

    <?php if (!empty($qrUrl)): ?>
        <p class="text-secondary mb-1">Отсканируйте QR-код приложением банка или откройте ссылку на телефоне.</p>
        <img src="<?= htmlspecialchars($qrUrl) ?>" alt="QR-код для оплаты по СБП" class="my-3"
             width="<?= (int)($qrConfig['qr_width'] ?? 300) ?>" height="<?= (int)($qrConfig['qr_width'] ?? 300) ?>">
    <?php else: ?>
        <?= MsgWarning('Не удалось нарисовать QR-код. Откройте ссылку на оплату в приложении банка.') ?>
    <?php endif ?>

    <div class="d-flex flex-wrap gap-2 justify-content-center my-3">
        <a href="<?= htmlspecialchars($payment->pay_link) ?>" class="btn btn-primary rounded-pill">
            <i class="bi bi-phone pe-2"></i>Открыть в приложении банка
        </a>
        <a href="<?= htmlspecialchars($request->url('pay_request/waiting')) ?>" class="btn btn-outline-secondary rounded-pill">
            <i class="bi bi-arrow-clockwise pe-2"></i>Я оплатил
        </a>
    </div>

    <p class="text-secondary small mb-0">Страница обновится сама, когда банк подтвердит оплату.</p>
</div>
<script>setTimeout(() => window.location.reload(), 7000);</script>
