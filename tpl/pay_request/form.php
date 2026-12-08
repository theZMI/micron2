<div class="container my-4" style="max-width: 640px;">
    <?= $msg ?>

    <form action="<?= GetCurUrl() ?>" method="post" class="row g-3">
        <input type="hidden" name="is_set" value="1">
        <input type="hidden" name="request_token" value="<?= htmlspecialchars($formToken) ?>">

        <div class="col-12">
            <label class="form-label" for="pr-title">За что оплата</label>
            <input class="form-control" id="pr-title" name="title" required maxlength="255"
                   value="<?= htmlspecialchars($form['title']) ?>" placeholder="Например: консультация или заказ №15">
        </div>

        <div class="col-12 col-sm-6">
            <label class="form-label" for="pr-amount">Сумма, <?= htmlspecialchars(Config('shop')['currency_sign']) ?></label>
            <input class="form-control" id="pr-amount" name="amount" inputmode="decimal" required
                   value="<?= htmlspecialchars($form['amount']) ?>" placeholder="1 500">
        </div>

        <div class="col-12 col-sm-6">
            <label class="form-label" for="pr-phone">Телефон <span class="text-secondary">(необязательно)</span></label>
            <input class="form-control" id="pr-phone" name="phone" type="tel"
                   value="<?= htmlspecialchars($form['phone']) ?>" placeholder="+7 (___) ___-__-__">
        </div>

        <div class="col-12 col-sm-6">
            <label class="form-label" for="pr-name">Имя</label>
            <input class="form-control" id="pr-name" name="name" required
                   value="<?= htmlspecialchars($form['name']) ?>">
        </div>

        <div class="col-12 col-sm-6">
            <label class="form-label" for="pr-email">E-mail</label>
            <input class="form-control" id="pr-email" name="email" type="email" required
                   value="<?= htmlspecialchars($form['email']) ?>">
        </div>

        <div class="col-12">
            <label class="form-label" for="pr-comment">Комментарий <span class="text-secondary">(необязательно)</span></label>
            <textarea class="form-control" id="pr-comment" name="comment" rows="3"
                      maxlength="2000"><?= htmlspecialchars($form['comment']) ?></textarea>
        </div>

        <div class="col-12 d-flex flex-wrap gap-2 align-items-center">
            <button type="submit" class="btn btn-primary rounded-pill px-4">
                <i class="bi bi-arrow-right-circle pe-2"></i>Создать заявку
            </button>
            <span class="text-secondary small">Сумма от <?= ShopPrice((int)Config(['pay_request', 'min_amount'])) ?>
                до <?= ShopPrice((int)Config(['pay_request', 'max_amount'])) ?></span>
        </div>
    </form>
</div>
