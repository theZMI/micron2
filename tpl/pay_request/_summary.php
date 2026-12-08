<div class="card border-0 site-glass mb-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between gap-3 text-secondary small mb-2">
            <span>Заявка №<?= (int)$request->id ?></span>
            <span><?= htmlspecialchars($request->statusName()) ?></span>
        </div>
        <h2 class="h5 mb-1"><?= htmlspecialchars($request->title) ?></h2>
        <div class="fs-4 mb-0"><?= ShopPrice((int)$request->amount) ?></div>
        <?php if ((string)$request->customer_email !== ''): ?>
            <div class="text-secondary small mt-2"><?= htmlspecialchars($request->customer_email) ?></div>
        <?php endif ?>
        <?php if ((string)$request->comment !== ''): ?>
            <div class="text-secondary small mt-2"><?= nl2br(htmlspecialchars($request->comment)) ?></div>
        <?php endif ?>
    </div>
</div>
