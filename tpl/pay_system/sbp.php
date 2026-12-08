<div class="container my-4 text-center" style="max-width: 640px;">
    <h1 class="mb-3">Оплата заказа №<?= $order->id ?></h1>
    <p class="text-secondary">
        Отсканируйте QR-код приложением банка или откройте ссылку на телефоне.
        Сумма: <b><?= ShopPrice((int)$order->total_amount) ?></b>
    </p>

    <?php if ($qrUrl): ?>
        <img src="<?= htmlspecialchars($qrUrl) ?>" alt="QR-код для оплаты по СБП" class="my-3"
             width="<?= (int)($qrConfig['qr_width'] ?? 300) ?>" height="<?= (int)($qrConfig['qr_width'] ?? 300) ?>">
    <?php else: ?>
        <?= MsgWarning('Не удалось нарисовать QR-код. Откройте ссылку на оплату в приложении банка.') ?>
    <?php endif ?>

    <div class="d-flex flex-wrap gap-2 justify-content-center my-3">
        <a href="<?= htmlspecialchars($payment->pay_link) ?>" class="btn btn-primary rounded-pill">
            <i class="bi bi-phone pe-2"></i>Открыть в приложении банка
        </a>
        <a href="<?= htmlspecialchars($order->url('pay_system/waiting')) ?>" class="btn btn-outline-secondary rounded-pill">
            <i class="bi bi-arrow-clockwise pe-2"></i>Я оплатил
        </a>
    </div>

    <p class="text-secondary small mb-0">Страница обновится сама, когда банк подтвердит оплату.</p>
</div>
<script>setTimeout(() => window.location.reload(), 7000);</script>
