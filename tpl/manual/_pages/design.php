<p class="lead">Сайт оформлен на Bootstrap 5.3 с собственными переменными, светлой и тёмной темой, шрифтом PT Sans и иконками Bootstrap Icons. Все стили - в <code>i/scss</code>, собираются webpack-ом.</p>

<p>Логотип в шапке и слово <code>Micron</code> в заголовке главной набраны шрифтом <code>Elemental End</code> (<code>i/fonts/elemental_end</code>). Кириллицы в нём нет, поэтому русский текст остаётся на PT Sans. Лицензия шрифта - CC BY-NC-ND 3.0: только некоммерческое использование, без изменений и производных (<code>i/fonts/elemental_end/license.txt</code>). Для коммерческого сайта шрифт нужно заменить.</p>

<h2>Главные файлы</h2>
<dl class="manual-defs">
    <dt><code>i/scss/_variables.scss</code></dt>
    <dd>Цвета, шрифты, скругления и прочие переменные Bootstrap - для светлой (<code>$body-bg</code>, <code>$body-color</code>) и тёмной темы (<code>$body-bg-dark</code>, <code>$body-color-dark</code>). Поменяйте <code>$primary</code> или шрифт - и изменится весь сайт.</dd>
    <dt><code>i/scss/bootstrap_overwrite.scss</code></dt>
    <dd>Переопределения Bootstrap под стиль сайта: кнопки (<code>.btn</code> - пилюля 54px, <code>.btn-sm</code>/<code>.btn-lg</code>; все заливки Bootstrap переведены в стекло), пагинация, offcanvas и шапка. Подключается сразу после Bootstrap, поэтому менять вид этих компонентов нужно здесь, а не в шаблонах.</dd>
    <dt><code>i/scss/components/theme.scss</code></dt>
    <dd>CSS-переменные сайта для обеих тем (<code>--site-panel</code>, <code>--site-line</code>, <code>--site-fill</code>...), «стеклянные» панели, анимация ссылок, переключатель темы.</dd>
    <dt><code>i/scss/_all.scss</code></dt>
    <dd>Список всех подключаемых стилей.</dd>
    <dt><code>i/scss/components/*</code>, <code>i/scss/*.scss</code></dt>
    <dd>Стили меню, футера, форм, страниц (магазин, кабинет, документация...).</dd>
</dl>

<h2>Светлая и тёмная тема</h2>
<p>Тема задаётся атрибутом <code>data-bs-theme="light|dark"</code> у <code>&lt;html&gt;</code> - это стандартный механизм Bootstrap 5.3. Скрипт <code>tpl/_main_tpl/theme_init.php</code> выполняется в самом начале <code>&lt;head&gt;</code>, поэтому страница не «мигает» при загрузке. Тема выбирается так:</p>
<ol>
    <li>выбор посетителя, сохранённый переключателем (<code>localStorage</code>, ключ <code>site-theme</code>);</li>
    <li>иначе - тема операционной системы;</li>
    <li>иначе - тёмная.</li>
</ol>
<p>Переключатель (солнце / луна) выводится компонентом <code>_main_tpl/theme_switch</code> в шапке, а смена темы анимируется кругом от кнопки (View Transitions API, где браузер его поддерживает).</p>

<h3>Как писать стили под обе темы</h3>
<p>Не задавайте цвета жёстко - используйте переменные, которые сами меняются вместе с темой:</p>
<?= DocCode(<<<'CODE'
    .news-card {
        @include site-glass;                     // Полупрозрачная панель с размытием и тенью
        border-radius: $border-radius-lg;
        color: var(--bs-body-color);             // Основной цвет текста
        border-bottom: 1px solid var(--site-line); // Тонкая линия

        .news-date {
            color: var(--bs-secondary-color);    // Второстепенный текст
        }

        &:hover {
            background: var(--site-fill);        // Лёгкая заливка
        }
    }

    // Если всё же нужно что-то только для тёмной темы:
    [data-bs-theme="dark"] .news-card {
        box-shadow: none;
    }
    CODE, 'css', 'i/scss/news.scss') ?>
<p>Классы Bootstrap (<code>text-body</code>, <code>text-secondary</code>, <code>bg-body-tertiary</code>, <code>border</code>...) тоже работают в обеих темах. На публичных страницах (класс <code>site-sky</code> у <code>&lt;html&gt;</code>) старые классы для светлого фона - <code>text-dark</code>, <code>bg-white</code>, <code>btn-primary</code> - автоматически переопределены, чтобы готовые шаблоны (вход, регистрация, оплата) читались и в тёмной теме.</p>

<h2>Размеры текста</h2>
<p>Размеры текста - только из шкалы Bootstrap 5 (переменные в <code>i/scss/_variables.scss</code>), своих промежуточных размеров не заводим:</p>
<div class="manual-table-wrap">
<table>
    <tr><th>Переменная</th><th>Размер</th><th>Для чего</th></tr>
    <tr><td><code>$site-font-xs</code></td><td>0.75rem</td><td>Счётчики, бейджи, метки, код в блоках</td></tr>
    <tr><td><code>$site-font-sm</code></td><td>0.875rem</td><td>Мелкий текст: футер, хлебные крошки, подписи, заметки, таблицы (то же, что <code>.small</code>)</td></tr>
    <tr><td><code>$site-font-md</code></td><td>1rem</td><td>Основной текст</td></tr>
    <tr><td><code>$site-font-lg</code></td><td>1.25rem</td><td><code>.lead</code>, акценты, итоговые суммы</td></tr>
    <tr><td><code>$site-h1</code> ... <code>$site-h5</code></td><td>2.5 / 2 / 1.75 / 1.5 / 1.25rem</td><td>Заголовки (как h1-h5 в Bootstrap)</td></tr>
    <tr><td><code>$site-page-title</code></td><td>от 2.5 до 3.5rem</td><td>Крупный заголовок страницы (<code>.page-title</code>)</td></tr>
</table>
</div>
<p>Размеры иконок к шкале не относятся - они подбираются под соседний текст.</p>

<h2>Кнопки и заголовки</h2>
<?= DocCode(<<<'CODE'
    <h1 class="page-title">Каталог</h1>  <!-- Крупный узкий заголовок страницы -->

    <a href="#" class="btn btn-primary">Главная кнопка<i class="bi bi-chevron-right"></i></a> <!-- Стекло в акценте -->
    <a href="#" class="btn btn-outline-secondary">Второстепенная</a>  <!-- Прозрачная, с рамкой -->
    <a href="#" class="btn btn-dark">Тёмная</a>  <!-- Тоже стекло -->
    CODE) ?>
<p>Кнопкам в ряд удобно задавать одинаковую минимальную ширину: <code>.btn-min-width</code> (11.5rem) или <code>.btn-min-width-lg</code> (15rem, для крупных кнопок). Стрелка при наведении у них такая же, как у остальных кнопок: появляется рядом с текстом и сдвигает его, чтобы текст со стрелкой остались по центру.</p>
<p>Все кнопки - «пилюли» (полностью скруглённые). Варианты - стандартные для Bootstrap, но там, где Bootstrap заливает кнопку сплошным цветом, у нас стекло: полупрозрачный фон в тон варианта и тонкая рамка. <code>.btn-primary</code> - сплошной акцент (<code>#0066FF</code>) с белым текстом и свечением, как <code>.btn-site-primary</code> в ITKD; остальные заливки - стекло в тон варианта, <code>.btn-outline-*</code> - прозрачные с рамкой, при наведении заливаются как одноимённая сплошная кнопка. Своих «лендинговых» классов кнопок нет: главная и внутренние страницы пользуются одними и теми же <code>.btn-*</code>. Иконка <code>bi-chevron-right</code> в кнопке выезжает при наведении.</p>

<h2>Карточки-ссылки</h2>
<p>Блочные ссылки - карточки с рамкой и подложкой: список компонентов на <code>/examples</code>, плитки разделов в документации, переходы «назад / далее» в мануале и блок «Документация» на главной. Оформление у всех одно - класс <code>.site-link-card</code> (<code>i/scss/components/link_card.scss</code>). Класс страницы задаёт только раскладку (отступы, сетку, шрифт, радиус через <code>--site-card-radius</code>), а рамка, подложка, тень и поведение при наведении живут в одном месте - новый блок получает их сразу.</p>
<p>При наведении и фокусе с клавиатуры карточка выглядит как выбранный пункт меню: акцентная заливка, тонкая акцентная рамка и чуть более жирный текст, только без синей точки под пунктом. Жирность набирается размытой тенью текста, а не <code>font-weight</code>: текст не дёргается и не меняет ширину строки, поэтому наведение плавное.</p>
<?= DocCode(<<<'CODE'
    <a class="ex-card site-link-card" href="...">Загрузка файлов через Ajax <i class="bi bi-arrow-right"></i></a>
    CODE) ?>

<h2>Главный шаблон</h2>
<dl class="manual-defs">
    <dt><code>tpl/_main_tpl.php</code></dt>
    <dd>Каркас страницы: <code>&lt;head&gt;</code> (общие мета-теги - <code>tpl/_common_head.php</code>), меню, хлебные крошки, контент, футер.</dd>
    <dt><code>src/_main_tpl/menu.php</code></dt>
    <dd>Пункты меню (массив: <code>link</code>, <code>name</code>, вложенный <code>list</code> для выпадающих списков), правое меню с иконками избранного, корзины и входа. Шапка прозрачная и становится «стеклом» при прокрутке (полупрозрачный фон <code>--site-header-glass</code> + <code>backdrop-filter</code>). Без каталога (<code>IS_CATALOG_ACTIVE=false</code>) пункты поиска, избранного, корзины и сравнения не выводятся.</dd>
    <dt><code>tpl/_dev/menu.php</code></dt>
    <dd>Разметка шапки. На телефоне кнопка-бургер открывает полноэкранное меню <code>#siteMobileMenu</code>: крупные пункты с номерами (как на itkd), поле поиска и иконки-действия. Высоту шапки скрипт <code>i/webpack/src/MainMenu.js</code> кладёт в <code>--site-menu-h</code> - её используют полноэкранное меню и первый экран лендинга.</dd>
    <dt><code>tpl/_main_tpl/page_header.php</code></dt>
    <dd>Шапка страницы: ссылка «назад», крупный заголовок и подпись. Вместе с оболочкой (<code>.lp-section &gt; .container.page-content</code>: ширина 1180, отступы, типографика) главный шаблон выводит её на <b>всех</b> страницах — кроме лендинга с <code>is_full_width_page</code>. Страница передаёт только данные: <code>Config('page_header', ['title' => …, 'lead' => …, 'back' => …])</code>; для <code>examples/&lt;имя&gt;</code> заголовок берётся из <code>core/config/examples.php</code>. Свою шапку в шаблонах страниц не рисуем — иначе стили начинают расходиться.</dd>
    <dt><code>tpl/_main_tpl/footer.php</code></dt>
    <dd>Футер.</dd>
</dl>
<p>У админки свой главный шаблон (<code>_admin/_main_tpl</code>), она всегда светлая. У кабинета пользователя - свой внутренний шаблон (<code>user/_main_tpl</code>) внутри общего.</p>

<h2>Страница с отдельным оформлением</h2>
<?= DocCode(<<<'CODE'
    // В контроллере лендинга
    Config('main_tpl', '_landing_tpl');                        // Свой главный шаблон
    Config(['html_container_attrs', 'class'], 'landing-page'); // Свой класс у <html>
    CODE) ?>