<div class="container my-5 text-center" style="max-width: 640px;">
    <?= $msg ?>
    <div class="spinner-border text-primary mb-3" role="status"></div>
    <p class="text-secondary">Обычно это занимает несколько секунд.</p>

    <?php IncludeCom('pay_request/_summary', ['request' => $request]) ?>

    <a href="<?= GetCurUrl() ?>" class="btn btn-primary rounded-pill"><i class="bi bi-arrow-clockwise pe-2"></i>Обновить</a>
    <?php if (!empty($payUrl)): ?>
        <a href="<?= htmlspecialchars($payUrl) ?>" class="btn btn-link">Вернуться к оплате</a>
    <?php endif ?>
</div>
<script>setTimeout(() => window.location.reload(), 5000);</script>
