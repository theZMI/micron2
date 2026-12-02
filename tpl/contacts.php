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
                <a class="btn <?= !empty($contact['accent']) ? 'btn-primary' : 'btn-outline-secondary' ?> ct-btn"
                   href="<?= $contact['link'] ?>"<?= !empty($contact['external']) ? ' target="_blank" rel="noopener"' : '' ?>>
                    <?= $contact['button'] ?> <i class="bi bi-arrow-right"></i>
                </a>
            </article>
        <?php endforeach ?>
    </div>
</div>