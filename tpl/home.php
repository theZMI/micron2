<?php // Главная: лендинг движка. Данные — src/home.php, стили — i/scss/home_page.scss ?>
<?php IncludeCom('_dev/reveal') ?>

<section class="lp-hero" id="top">
    <div class="container lp-hero-inner">
        <div class="lp-hero-copy">
            <div class="lp-eyebrow" data-reveal><span class="lp-eyebrow-dot"></span>PHP 8.2 · HMVC</div>

            <h1 class="lp-h1 lp-hero-title" data-reveal style="--delay:.06s">
                <span class="lp-brand">Micron</span>
                <span class="lp-hero-tagline">Лёгкий PHP-фреймворк с HMVC-архитектурой</span>
            </h1>

            <p class="lp-lead" data-reveal style="--delay:.12s">
                Страница — это пара файлов: <code>src</code> — для кода и <code>tpl</code> — для шаблона,
                а всё остальное уже настроено.<br>
                Роутинг, модели, админка, магазин и приём оплаты и многое, многое другое — уже готово.
            </p>

            <div class="lp-hero-actions" data-reveal style="--delay:.18s">
                <a class="btn btn-primary" href="<?= SiteRoot('manual') ?>">Документация <i class="bi bi-chevron-right"></i></a>
                <a class="btn btn-outline-secondary" href="<?= SiteRoot('manual&p=fast_start') ?>">Быстрый старт <i class="bi bi-chevron-right"></i></a>
            </div>

            <ul class="lp-hero-chips" data-reveal style="--delay:.24s">
                <li><i class="bi bi-check2-circle"></i>PHP 8.2+</li>
                <li><i class="bi bi-check2-circle"></i>MySQL 8</li>
                <li><i class="bi bi-check2-circle"></i>Bootstrap 5</li>
                <li><i class="bi bi-check2-circle"></i>Vue 3</li>
            </ul>
        </div>

        <div class="lp-visual" data-reveal style="--delay:.1s">
            <div class="lp-code" data-code-switcher>
                <div class="lp-code-bar">
                    <span class="lp-code-dot"></span><span class="lp-code-dot"></span><span class="lp-code-dot"></span>
                    <button type="button" class="lp-code-tab is-active" data-code-tab="src" aria-selected="true">src/home.php</button>
                    <button type="button" class="lp-code-tab" data-code-tab="tpl" aria-selected="false">tpl/home.php</button>
                </div>

                <pre class="lp-code-body" data-code-pane="src"><code><span class="tok-key">&lt;?php</span>
<span class="tok-com">// src/home.php - данные страницы</span>
<span class="tok-var">$articles</span> = (<span class="tok-key">new</span> <span class="tok-fn">ArticleModel</span>())<span class="tok-tag">-&gt;</span><span class="tok-fn">getList</span>([
    <span class="tok-str">'sort'</span>  =&gt; <span class="tok-str">'date DESC'</span>,
    <span class="tok-str">'limit'</span> =&gt; <span class="tok-str">12</span>,
]);

<span class="tok-com">// Понадобится пагинатору в шаблоне</span>
<span class="tok-var">$total</span> = (<span class="tok-key">new</span> <span class="tok-fn">ArticleModel</span>())<span class="tok-tag">-&gt;</span><span class="tok-fn">count</span>();</code></pre>

                <pre class="lp-code-body" data-code-pane="tpl" hidden><code><span class="tok-com">&lt;!-- tpl/home.php - разметка страницы --&gt;</span>
<span class="tok-tag">&lt;h1&gt;</span>Статьи<span class="tok-tag">&lt;/h1&gt;</span>

<span class="tok-key">&lt;?php</span> <span class="tok-key">foreach</span> (<span class="tok-var">$articles</span> <span class="tok-key">as</span> <span class="tok-var">$article</span>): <span class="tok-key">?&gt;</span>
    <span class="tok-tag">&lt;a</span> <span class="tok-attr">href</span>=<span class="tok-str">"&lt;?= $article-&gt;url() ?&gt;"</span><span class="tok-tag">&gt;</span>
        <span class="tok-key">&lt;?=</span> <span class="tok-var">$article</span><span class="tok-tag">-&gt;</span>title <span class="tok-key">?&gt;</span>
    <span class="tok-tag">&lt;/a&gt;</span>
<span class="tok-key">&lt;?php</span> <span class="tok-key">endforeach</span> <span class="tok-key">?&gt;</span>

<span class="tok-key">&lt;?php</span> <span class="tok-fn">IncludeCom</span>(<span class="tok-str">'_dev/paginator'</span>, [
    <span class="tok-str">'total'</span> =&gt; <span class="tok-var">$total</span>,
]) <span class="tok-key">?&gt;</span></code></pre>

                <div class="lp-code-foot">
                    <span><code>/home</code> — страница уже работает</span>
                    <span>без роутера и конфигов</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="lp-section" id="features">
    <div class="container">
        <div class="lp-section-head">
            <div>
                <div class="lp-eyebrow lp-eyebrow-plain" data-reveal>Возможности</div>
                <h2 class="lp-h2" data-reveal style="--delay:.05s">Всё для сайта —<br>в одной заготовке</h2>
            </div>
            <p class="lp-section-lead" data-reveal style="--delay:.1s">
                Компоненты, роутинг, база, ассеты и готовые модули. Ничего не нужно доставлять
                отдельными пакетами — можно удалить лишнее, а не искать недостающее.
            </p>
        </div>

        <div class="lp-features">
            <?php foreach ($features as $i => $feature): ?>
                <article class="lp-feature" data-reveal style="--delay:<?= number_format(min($i, 5) * 0.04, 2, '.', '') ?>s">
                    <span class="lp-feature-icon"><i class="bi <?= $feature['icon'] ?>"></i></span>
                    <h3><?= $feature['title'] ?></h3>
                    <p><?= $feature['text'] ?></p>
                    <div class="lp-tags">
                        <?php foreach ($feature['tags'] as $tag): ?>
                            <span><?= $tag ?></span>
                        <?php endforeach ?>
                    </div>
                </article>
            <?php endforeach ?>
        </div>
    </div>
</section>

<section class="lp-section" id="how">
    <div class="container">
        <div class="lp-section-head">
            <div>
                <div class="lp-eyebrow lp-eyebrow-plain" data-reveal>Как это работает</div>
                <h2 class="lp-h2" data-reveal style="--delay:.05s">Четыре шага<br>до первой страницы</h2>
            </div>
            <p class="lp-section-lead" data-reveal style="--delay:.1s">
                Без генераторов и установки пакетов: клонировали, описали страницу, открыли адрес.
                Дальше — по документации, раздел за разделом.
            </p>
        </div>

        <ol class="lp-steps">
            <?php foreach ($steps as $i => $step): ?>
                <li class="lp-step" data-reveal style="--delay:<?= number_format($i * 0.06, 2, '.', '') ?>s">
                    <span class="lp-step-num">0<?= $i + 1 ?></span>
                    <span class="lp-step-icon"><i class="bi <?= $step['icon'] ?>"></i></span>
                    <h3><?= $step['title'] ?></h3>
                    <p><?= $step['text'] ?></p>
                </li>
            <?php endforeach ?>
        </ol>
    </div>
</section>

<section class="lp-section" id="docs">
    <div class="container">
        <div class="lp-section-head">
            <div>
                <div class="lp-eyebrow lp-eyebrow-plain" data-reveal>Документация</div>
                <h2 class="lp-h2" data-reveal style="--delay:.05s"><?= $manualCount ?> разделов<br>по делу</h2>
            </div>
            <p class="lp-section-lead" data-reveal style="--delay:.1s">
                От установки до приёма оплаты. Каждый раздел — про то, как это работает внутри,
                с примерами кода из этого же движка.
            </p>
        </div>

        <div class="lp-docs">
            <?php foreach ($docs as $i => $doc): ?>
                <a class="lp-doc site-link-card" href="<?= $doc['link'] ?>" data-reveal style="--delay:<?= number_format(min($i, 4) * 0.05, 2, '.', '') ?>s">
                    <div class="lp-doc-top">
                        <span class="lp-doc-icon"><i class="bi <?= $doc['icon'] ?>"></i></span>
                        <span class="lp-doc-count"><?= $doc['count'] ?> разд.</span>
                    </div>
                    <h3><?= $doc['title'] ?></h3>
                    <p><?= $doc['text'] ?></p>
                    <span class="lp-doc-more">Открыть <i class="bi bi-arrow-right"></i></span>
                </a>
            <?php endforeach ?>

            <a class="lp-doc lp-doc-all site-link-card" href="<?= SiteRoot('manual') ?>" data-reveal style="--delay:.25s">
                <div class="lp-doc-top">
                    <span class="lp-doc-icon"><i class="bi bi-collection"></i></span>
                    <span class="lp-doc-count"><?= $manualCount ?> разд.</span>
                </div>
                <h3>Все разделы</h3>
                <p>Оглавление документации: от введения и установки до безопасности и настройки серверов.</p>
                <span class="lp-doc-more">Открыть документацию <i class="bi bi-arrow-right"></i></span>
            </a>
        </div>
    </div>
</section>

<section class="lp-section" id="start">
    <div class="container">
        <div class="lp-cta" data-reveal>
            <div class="lp-cta-inner">
                <div>
                    <span class="lp-cta-eyebrow">Заготовка</span>
                    <h2>Забирайте движок</h2>
                    <p>
                        Открытый репозиторий: клонируйте, запустите <code>make start</code> и соберите сайт
                        на готовых модулях. Лишнее можно удалить — движок останется рабочим.
                    </p>
                </div>
                <div class="lp-cta-actions">
                    <a class="btn btn-light" href="https://github.com/theZMI/micron2" target="_blank" rel="noopener"><i class="bi bi-github"></i> GitHub</a>
                    <a class="btn btn-outline-light" href="<?= SiteRoot('manual&p=setup') ?>">Как установить <i class="bi bi-chevron-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<bottom>
    <script>
        // Переключение вкладок в окне кода: src (данные) / tpl (шаблон)
        (function () {
            var card = document.querySelector('[data-code-switcher]');
            if (!card) {
                return;
            }

            var tabs = [].slice.call(card.querySelectorAll('[data-code-tab]'));
            var panes = [].slice.call(card.querySelectorAll('[data-code-pane]'));

            function show(name) {
                tabs.forEach(function (tab) {
                    var active = tab.getAttribute('data-code-tab') === name;
                    tab.classList.toggle('is-active', active);
                    tab.setAttribute('aria-selected', active ? 'true' : 'false');
                });
                panes.forEach(function (pane) {
                    pane.hidden = pane.getAttribute('data-code-pane') !== name;
                });
            }

            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    show(tab.getAttribute('data-code-tab'));
                });
            });
        })();
    </script>
</bottom>