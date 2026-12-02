<?php // Подвал: логотип и ссылки в одной строке, описание - на всю ширину, снизу копирайт ?>
<footer id="footer">
    <div class="container">
        <div class="footer-top">
            <a href="<?= SiteRoot() ?>" class="site-logo-text">Micron</a>

            <nav class="footer-links" aria-label="Ссылки">
                <a href="https://github.com/theZMI/micron2" target="_blank" rel="noopener"><i class="bi bi-github" aria-hidden="true"></i> GitHub</a>
                <a href="https://thezmi.pro/" target="_blank" rel="noopener">theZMI</a>
            </nav>
        </div>

        <p class="footer-about">PHP-фреймворк с компонентной моделью: маленькое ядро, готовые модули и документация по всем подсистемам.</p>

        <div class="footer-bottom">
            <span>© <?= date('Y') ?> Micron</span>
        </div>
    </div>
</footer>
