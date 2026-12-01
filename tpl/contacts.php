<?php // Контакты. Данные — src/contacts.php, шапка и сетка — главный шаблон, стили — i/scss/contacts_page.scss ?>
<?php IncludeCom('_dev/reveal') ?>
<div class="ct-page">
    <div class="ct-grid">
        <?php foreach ($contacts as $i => $contact): ?>
            <?php $delay = number_format($i * 0.06, 2, '.', '') ?>
            <article class="ct-card" data-reveal style="--delay:<?= $delay ?>s">
                <span class="ct-icon"><i class="bi <?= $contact['icon'] ?>"></i></span>
                <h2><?= $contact['title'] ?></h2>
                <p class="ct-value"><a href="<?= $contact['link'] ?>"<?= !empty($contact['external']) ? ' target="_blank" rel="noopener"' : '' ?>><?= $contact['value'] ?></a></p>
                <p class="ct-hint"><?= $contact['hint'] ?></p>
                <a class="lp-btn <?= !empty($contact['accent']) ? 'lp-btn-accent' : 'lp-btn-glass' ?> ct-btn"
                   href="<?= $contact['link'] ?>"<?= !empty($contact['external']) ? ' target="_blank" rel="noopener"' : '' ?>>
                    <?= $contact['button'] ?> <i class="bi bi-arrow-right"></i>
                </a>
            </article>
        <?php endforeach ?>
    </div>

    <div class="lp-note ct-note" data-reveal>
        <i class="bi bi-code-slash"></i>
        <p>
            <strong>Это заготовка.</strong> Контакты живут в <code>lang/ru/_autoload/contacts.php</code>
            (телефон и почта) и в <code>src/contacts.php</code> (карточки) — замените на свои.
        </p>
    </div>
</div>
