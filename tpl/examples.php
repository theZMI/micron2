<?php // Список компонентов и примеров. Данные — src/examples.php (core/config/examples.php), стили — i/scss/examples.scss ?>
<?php IncludeCom('_dev/reveal') ?>
<div class="ex-page">
            <?php if (!$isAvailable): ?>
                <div class="lp-note" data-reveal>
                    <i class="bi bi-info-circle"></i>
                    <p>
                        <strong>Сейчас только список.</strong> Живые примеры открываются в режиме разработки —
                        поставьте <code>DEBUG_MODE=1</code> в <code>.env</code>, и ссылки заработают.
                    </p>
                </div>
            <?php endif ?>

            <?php $groupIndex = 0; ?>
            <?php foreach ($groups as $groupName => $items): ?>
                <?php $groupIndex++; ?>
                <section class="ex-group" id="ex-<?= $groupIndex ?>">
                    <div class="ex-group-head" data-reveal>
                        <h2 class="lp-h2 ex-group-title"><?= $groupName ?></h2>
                        <span class="ex-group-count"><?= count($items) ?></span>
                    </div>

                    <div class="ex-grid">
                        <?php $itemIndex = 0; ?>
                        <?php foreach ($items as $uri => $name): ?>
                            <?php
                            $delay = number_format(min($itemIndex, 5) * 0.03, 2, '.', '');
                            $itemIndex++;
                            ?>
                            <?php if (str_starts_with($uri, '/')): ?>
                                <a class="ex-card site-link-card" href="<?= SiteRoot(ltrim($uri, '/')) ?>" data-reveal style="--delay:<?= $delay ?>s">
                                    <span><?= $name ?></span><i class="bi bi-arrow-right"></i>
                                </a>
                            <?php elseif ($isAvailable): ?>
                                <a class="ex-card site-link-card" href="<?= SiteRoot("examples/{$uri}") ?>" data-reveal style="--delay:<?= $delay ?>s">
                                    <span><?= $name ?></span><i class="bi bi-arrow-right"></i>
                                </a>
                            <?php else: ?>
                                <div class="ex-card is-off" data-reveal style="--delay:<?= $delay ?>s">
                                    <span><?= $name ?></span><i class="bi bi-lock"></i>
                                </div>
                            <?php endif ?>
                        <?php endforeach ?>
                    </div>
                </section>
            <?php endforeach ?>
</div>