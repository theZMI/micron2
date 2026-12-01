<section class="lp-above page-above">
    <div class="container">
        <?php if (!empty($back['link'])): ?>
            <a class="page-back" href="<?= $back['link'] ?>">
                <i class="bi bi-arrow-left" aria-hidden="true"></i><?= $back['text'] ?? 'Назад' ?>
            </a>
        <?php endif ?>

        <h1 class="lp-h1"><?= $title ?></h1>

        <?php if ($lead !== ''): ?>
            <p class="lp-lead"><?= $lead ?></p>
        <?php endif ?>
    </div>
</section>
