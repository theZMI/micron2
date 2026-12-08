
<h2>Вставка компонента</h2>
<p>Вставить компонент можно в любом месте кода, но чаще всего это происходит в tpl-файлах. Например, подключим меню в шапке сайта:</p>
<?= DocCode(<<<'CODE'
    <header class="site-header">
        <a href="<?= SiteRoot() ?>" title="На главную">
            <img src="<?= Root('i/image/logo.png') ?>" alt="Логотип">
        </a>
        <?php IncludeCom('menu') ?>
    </header>
    CODE) ?>

<h2>Передача параметров</h2>
<p>В компонент можно передать параметры - в нём они станут обычными переменными (ключ массива - имя переменной):</p>
<?= DocCode(<<<'CODE'
    <?php IncludeCom('menu', ['active' => GetQuery(), 'color' => 'dark']) ?>
    <!-- В src/menu.php и tpl/menu.php доступны $active и $color -->
    CODE) ?>
<p>Доступен и способ передачи как в адресе:</p>
<?= DocCode(<<<'CODE'
    <?php IncludeCom('menu&color=black', ['active' => GetQuery()]) ?>
    CODE) ?>
<p>Но помните, что при такой передаче переменная <code>color</code> записывается в массив <code>$_GET</code> и останется там после работы компонента - как при обычном вызове через адрес в браузере.</p>
<p>Переменные из src-файла компонента видны в его tpl-файле, но не «вытекают» наружу: каждый компонент работает в своей области видимости. Глобально доступны только <code>$g_lang</code>, <code>$g_user</code>, <code>$g_admin</code> и настройки через <code>Config()</code>.</p>

<h2>Прерывание компонента</h2>
<p>Пусть компонент <code>news</code> состоит из <code>src/news.php</code> и <code>tpl/news.php</code>. Если новостей нет, с помощью <code>ExitCom()</code> мы запрещаем подключение шаблона:</p>
<?= DocCode(<<<'CODE'
    <?php

    $page = max(1, (int)Get('page', 1));
    $news = (new NewsModel())->getList($page);

    if (empty($news)) {
        ExitCom(); // Нет новостей - блок не выводим
        return;    // и дальше код src-файла не выполняем
    }
    CODE, 'php', 'src/news.php') ?>

<h2>Свой &lt;head&gt; и &lt;bottom&gt; в компоненте</h2>
<p>Любой компонент может объявить секцию <code>&lt;head&gt;</code> - Micron соберёт все такие секции страницы в одну и перенесёт в <code>&lt;head&gt;</code> главного шаблона. Так компонент сам подключает нужные ему стили, скрипты и мета-теги. Если компонент подключён на странице несколько раз, файлы подключатся один раз.</p>
<p>Аналогично <code>&lt;bottom&gt;...&lt;/bottom&gt;</code> собирается и вставляется перед <code>&lt;/body&gt;</code> - удобно для скриптов, которым нужна вся разметка страницы.</p>
<?= DocCode(<<<'CODE'
    <head>
        <link rel="stylesheet" type="text/css" href="<?= Root('i/css/news.css') ?>"/>
        <meta name="robots" content="noindex">
    </head>

    <div class="news-list">
        <?php foreach ($news as $item): ?>
            <article><?= $item->title ?></article>
        <?php endforeach; ?>
    </div>

    <bottom>
        <script src="<?= Root('i/js/news.js') ?>"></script>
        <script>initNews();</script>
    </bottom>
    CODE, 'php', 'tpl/news.php') ?>

<h2>Заголовок и SEO страницы</h2>
<p>Заголовок, описание и ключевые слова берутся из <code>$g_lang['m_title']</code>, <code>m_description</code>, <code>m_keyWords</code>. Их можно задать в языковом файле страницы или прямо в контроллере:</p>
<?= DocCode(<<<'CODE'
    $g_lang['m_title']       = $product->name . L('m_titlePostfix');
    $g_lang['m_description'] = TextWithMaxLen(strip_tags($product->description), 160);
    CODE) ?>
<p>Если заголовок не задан, движок возьмёт заголовок шапки страницы (<code>Config('page_header')['title']</code>), а без шапки - текст первого <code>&lt;h1&gt;</code> контента (функция <code>AutoTitle</code>).</p>

<h2>Хлебные крошки</h2>
<?= DocCode(<<<'CODE'
    BreadCrumb::getInstance()->add(['text' => 'Каталог', 'link' => SiteRoot('shop')]);
    BreadCrumb::getInstance()->add(['text' => $product->name]);
    CODE) ?>
<p>Крошки выводятся в главном шаблоне, если в них больше одного шага (первый шаг - главная - добавляется сам).</p>

<h2>Ответ без главного шаблона (AJAX, JSON, файлы)</h2>
<?= DocCode(<<<'CODE'
    <?php

    Config('is_load_in_main_tpl', false);
    header('Content-Type: application/json');
    echo json_encode(['count' => ShopCart::count()]);
    CODE) ?>
<p>Для API удобнее <code>(new ApiResponse())-&gt;normal($data)</code> - смотрите <a href="<?= $url('users') ?>">Пользователи и API</a>.</p>

<h2>Служебные компоненты</h2>
<p>Компоненты, у которых любая часть пути начинается с <code>_</code> (<code>_main_tpl</code>, <code>_seo</code>, <code>_dev/paginator</code>), по адресу не открываются - их подключают только из кода. Это защищает от вызова «внутренностей» сайта напрямую. Исключения заданы явными маршрутами (админка, cron) - смотрите <a href="<?= $url('routing') ?>">Роутинг</a>.</p>

<h2>Готовые компоненты (<code>_dev</code>)</h2>
<dl class="manual-defs">
    <dt><code>_dev/menu</code></dt>
    <dd>Меню на Bootstrap с выпадающими списками и бейджами (используется в шапке сайта).</dd>
    <dt><code>_dev/paginator</code></dt>
    <dd>Постраничная навигация.</dd>
    <dt><code>_dev/simple_captcha_code</code>, <code>_dev/simple_captcha_code_in_modal_wnd</code></dt>
    <dd>Капча-картинка: <code>IncludeCom('_dev/simple_captcha_code', ['captcha' =&gt; GetCaptchaInstance()])</code>.</dd>
    <dt><code>_dev/simple_captcha_code_2</code>, <code>_dev/simple_captcha_code_2_in_modal_wnd</code></dt>
    <dd>Google reCAPTCHA.</dd>
    <dt><code>_dev/pin_code_block</code></dt>
    <dd>Поля ввода одноразового кода: автопереход, вставка из буфера, автосабмит, таймер повторной отправки. На странице нужно Vue-приложение с <code>mixins: [window.pinCodeForm]</code>.</dd>
    <dt><code>_dev/rating_stars</code></dt>
    <dd>Звёзды рейтинга: <code>['rating' =&gt; 3, 'jsCallback' =&gt; 'onRate']</code>.</dd>
    <dt><code>_dev/bootstrap_validator</code></dt>
    <dd>Проверка форм на стороне браузера штатными средствами Bootstrap 5: форма с классом <code>.needs-validation</code> (или <code>data-toggle="validator"</code>) не отправится, пока поля не пройдут проверку HTML5 (<code>required</code>, <code>type="email"</code>, <code>pattern</code>, <code>minlength</code>…); подсказки - блоки <code>.invalid-feedback</code> сразу после поля. Проверка срабатывает раньше <code>ajaxForm</code>.</dd>
    <dt><code>_dev/jqueryui</code></dt>
    <dd>jQuery UI 1.14: календарь с русской локализацией, slider, sortable, draggable/droppable, resizable, autocomplete, accordion, tabs, dialog, эффекты. Подключён на всех страницах в <code>tpl/_common_head.php</code>, поля с классами <code>.datepicker</code> и <code>.datepicker-with-min-date</code> становятся календарями сами. Bootstrap 5 перехватывает <code>$.fn.button</code>, поэтому компонент возвращает его jQuery UI (нужен диалогам), а бутстраповский плагин доступен как <code>$.fn.bsButton</code>.</dd>
    <dt><code>_dev/html_editor</code></dt>
    <dd>
        <p>Визуальный HTML-редактор <a href="https://xdsoft.net/jodit/" target="_blank" rel="noopener">Jodit</a> (MIT) вместо textarea. Им правятся тексты в админке («Страницы»), но его можно поставить в любую форму:</p>
        <?= DocCode(<<<'CODE'
            <?php IncludeCom('_dev/html_editor', [
                'name'   => 'text',  // Имя поля формы
                'value'  => $html,   // HTML для правки
                'height' => 200,     // Минимальная высота, px (дальше растёт вместе с текстом)
                // 'upload' => false, // Загрузка картинок: по умолчанию - только для вошедшего админа
            ]) ?>
            CODE, 'php', 'tpl/_admin/list/edit.php') ?>
        <p>Компонент выводит <code>&lt;textarea data-html-editor="…"&gt;</code> с исходным HTML - без JS это обычное поле. Сам Jodit (<code>i/webpack/src/HtmlEditor.js</code>, около 650 КБ) собирается отдельно от <code>app.js</code>, и его подгружает <code>HtmlEditorInit.js</code> только на страницах, где есть такое поле. Для полей, добавленных на страницу позже (AJAX, модальное окно), вызовите <code>window.initHtmlEditors(контейнер)</code>. Язык берётся из <code>&lt;html lang&gt;</code>, тема - из <code>data-bs-theme</code>. В сборку включены только русский и английский интерфейс: другой язык добавьте в <code>i/webpack/src/HtmlEditorLanguages.js</code>.</p>
        <p>Редактор настроен под вёрстку сайта: классы Bootstrap, пустые блоки, иконки <code>&lt;i class="bi ..."&gt;</code> и <code>&amp;nbsp;</code> не меняются, исходный код показывается и правится как есть (Jodit не грузит ничего с CDN). Вырезаются только <code>&lt;script&gt;</code>, <code>&lt;object&gt;</code>, <code>&lt;embed&gt;</code>, обработчики <code>on*</code> и ссылки <code>javascript:</code> - защита от XSS при вставке чужого HTML; <code>&lt;iframe&gt;</code> (видео, карты) можно.</p>
        <p>Картинки (кнопка «Изображение», вставка из буфера, перетаскивание) уходят POST-запросом на <code>/_admin/editor_upload</code> (<code>src/_admin/editor_upload.php</code>): только для админа, с проверкой CSRF, как всё в админке. Тип определяется по содержимому файла, а не по имени (jpg, png, gif, webp; SVG нельзя - внутри бывает JS), размер - до 10 МБ, имя - случайное, папка - <code>upl/editor/ГГГГ-ММ/</code>. Настройки - <code>core/config/html_editor.php</code>. Вставленной картинке ставится класс <code>img-fluid</code>.</p>
        <p>Раньше в движке был CKEditor 3 (2011 год, с известными XSS). При переносе в проект замените <code>IncludeCom('_dev/ckeditor/main', ['attrs' =&gt; ['name' =&gt; …, 'value' =&gt; …]])</code> на <code>_dev/html_editor</code>, удалите <code>lib/CKEditor</code>, <code>src/_dev/ckeditor</code>, <code>src/_admin/ckeditor_upload.php</code> и исключения <code>lib/CKEditor/</code> из <code>.htaccess</code> и <code>core/config/browser_data_cache.php</code>. Уже загруженные картинки из <code>upl/ckeditor/</code> остаются на месте.</p>
    </dd>
    <dt><code>_dev/scroll_to</code></dt>
    <dd>Плавная прокрутка окна или блока (плагин jQuery.ScrollTo). Подключается на нужной странице: <code>IncludeCom('_dev/scroll_to')</code>, дальше <code>$.scrollTo('#id', 500, {offset: -70})</code>, <code>$('.box').scrollTo('.item', 300)</code> или без JS - <code>&lt;a href="#id" data-scroll-to&gt;</code> (атрибуты <code>data-scroll-offset</code>, <code>data-scroll-duration</code>).</dd>
    <dt><code>_dev/pwa</code>, <code>_dev/network_status</code></dt>
    <dd>
        <p>PWA и индикатор сети. <code>_dev/pwa</code> подключается в <code>&lt;head&gt;</code> (в этом движке - уже в <code>tpl/_main_tpl.php</code>), <code>_dev/network_status</code> - в <code>&lt;body&gt;</code>. <code>manifest.json</code> и <code>service_worker.js</code> лежат в корне сайта и подключаются, только если файлы есть.</p>
        <p>Если сети нет, service worker показывает страницу <code>/offline</code> (<code>src|tpl/offline.php</code>, картинка вставляется через <code>GetBase64FromImage()</code>), а не ошибку браузера. Он перехватывает только переходы по страницам сайта; смена состояния видна в индикаторе сети. При <code>ENV=local</code> service worker не регистрируется. Файл <code>service_worker.js</code> отдаётся Apache напрямую (исключение в <code>.htaccess</code>).</p>
    </dd>
    <dt>Карусель, листающаяся при наведении: <code>.carousel-with-hovering</code></dt>
    <dd>Обычная Bootstrap-карусель (<code>.carousel</code>) с тремя слайдами: пока курсор над ней, показывается слайд, соответствующий трети ширины под мышкой, убрали - первый. Авто-переключение выключено, свайп на телефоне работает. Скрипт - <code>i/webpack/src/CarouselHovering.js</code>. Пример - <a href="<?= SiteRoot('examples/carousel_hovering') ?>">/examples/carousel_hovering</a>.</dd>
    <dt>Переключатели в стиле iOS: <code>.ios-like-switchers</code></dt>
    <dd>Обёртка <code>.ios-like-switchers</code> вокруг обычного Bootstrap <code>.form-switch</code>: кружок рисуется псевдоэлементом, включённое состояние заливается акцентом сайта. Размеры - как у <code>form-switch-sm/md/lg/xl</code> (<code>i/scss/components/switcher_sizes.scss</code>), цвета работают в светлой и тёмной теме. Стили - <code>i/scss/components/ios_like_switchers.scss</code>. Пример - <a href="<?= SiteRoot('examples/ios_switches') ?>">/examples/ios_switches</a>.</dd>
    <dt>Модальное окно и галерея: <code>data-toggle="lightbox"</code></dt>
    <dd>
        <p>Любая ссылка с <code>data-toggle="lightbox"</code> открывается в модальном окне Bootstrap 5 (<code>i/webpack/src/Lightbox.js</code>, стили - <code>i/scss/components/lightbox.scss</code>, подключено на всех страницах). Тип содержимого определяется по адресу: картинка - по расширению в пути (<code>.jpg</code>, <code>.png</code>, <code>.webp</code>…), ролик YouTube - по адресу ролика, остальное загружается по AJAX и вставляется в окно вместе со <code>&lt;script&gt;</code>. Ссылки с одинаковым <code>data-gallery</code> листаются как галерея (Carousel: стрелки, клавиши ←/→, свайп), картинки грузятся по мере листания.</p>
        <?= DocCode(<<<'CODE'
            <a href="/upl/1.jpg" data-toggle="lightbox" data-gallery="product" data-title="Вид спереди"><img src="/upl/200x200/1.jpg" alt=""></a>
            <a href="/upl/2.jpg" data-toggle="lightbox" data-gallery="product" data-title="Вид сбоку"><img src="/upl/200x200/2.jpg" alt=""></a>

            <!-- Страница по AJAX: в её контроллере Config('is_load_in_main_tpl', false) -->
            <a href="/feedback?modal=1" data-toggle="lightbox" data-title="Обратная связь" data-size="lg">Написать нам</a>

            <script>
                Lightbox.open({url: '/feedback?modal=1', title: 'Обратная связь', size: 'lg'});
                Lightbox.close();
            </script>
            CODE, 'html') ?>
        <p>Атрибуты: <code>data-title</code> - заголовок (у галереи - подпись картинки), <code>data-type</code> - <code>image</code> | <code>ajax</code> | <code>iframe</code> | <code>youtube</code>, если по адресу не понять (например, у картинки без расширения), <code>data-size</code> - <code>sm</code> | <code>lg</code> | <code>xl</code> | <code>fullscreen</code> (по умолчанию картинки и видео - <code>xl</code>, AJAX - обычное окно), <code>data-remote</code> - адрес вместо <code>href</code>. Окно одно на страницу (<code>.lightbox-modal</code>), события - обычные события Bootstrap: <code>shown.bs.modal</code>, <code>hidden.bs.modal</code>. Кнопка с <code>data-bs-dismiss="modal"</code> внутри AJAX-ответа закрывает окно. Пример - <a href="<?= SiteRoot('examples/lightbox') ?>">/examples/lightbox</a>.</p>
        <p>Заменил плагин ekko-lightbox (Bootstrap 3). Перенос в проект: атрибуты <code>data-toggle="lightbox"</code>, <code>data-gallery</code>, <code>data-title</code>, <code>data-type</code>, <code>data-remote</code> остались прежними, клик через <code>$(link).trigger('click')</code> тоже работает. Удалите <code>tpl/_dev/ekko_lightbox.php</code>, <code>i/js/_dev/ekko_lightbox/</code>, <code>i/css/_dev/ekko_lightbox.less</code> и строку <code>IncludeCom('_dev/ekko_lightbox')</code> из <code>tpl/_common_head.php</code>; параметр <code>ekkoLightboxFixer=1</code> в адресах больше не нужен (тип определяется по пути, а не по всей строке); вместо глобальной <code>g_isModalWndOpen</code> - <code>document.querySelector('.lightbox-modal.show')</code>. Подписи <code>data-footer</code> больше нет.</p>
    </dd>
    <dt>Select с поиском: Tom Select</dt>
    <dd>
        <p><a href="https://tom-select.js.org" target="_blank" rel="noopener">Tom Select</a> превращает <code>&lt;select&gt;</code> (одиночный или <code>multiple</code>) или <code>&lt;input&gt;</code> в поле с поиском, множественным выбором и своими вариантами; значение уходит с формой как у обычного поля. Подключён на всех страницах (<code>i/webpack/src/TomSelectInit.js</code>), тема Bootstrap 5 собирается из исходников пакета с переменными сайта, цвета - через <code>--bs-*</code> (<code>i/scss/components/tom_select.scss</code>), поэтому работает тёмная тема. Отличия от пакета: русские подписи («Ничего не найдено», «Добавить …») и у полей с несколькими значениями по умолчанию плагин <code>remove_button</code> (крестик у варианта).</p>
        <?= DocCode(<<<'CODE'
            <!-- Разметкой: включается само при загрузке страницы, настройки - JSON в атрибуте -->
            <select class="form-select" name="city" data-tom-select='{"placeholder": "Выберите город"}'>…</select>

            <script>
                // Из JS: варианты списком, свои варианты, не больше двух. В поле уходит "Test 1,Test 2"
                const tags = new TomSelect('#tags', {
                    options: [{value: 'Test 1', text: 'Test 1'}, {value: 'Test 2', text: 'Test 2'}],
                    items: ['Test 2'],
                    create: true,
                    maxItems: 2,
                });
                TomSelect.initAll(container); // [data-tom-select] в HTML, вставленном позже (AJAX, окно)
            </script>
            CODE, 'html') ?>
        <p>Заменил magicsuggest (последняя версия - 2022, нужна была прослойка <code>jQueryCompat.js</code> для jQuery 4). Перенос: <code>$('#x').magicSuggest({...})</code> → <code>new TomSelect('#x', {...})</code>; настройки: <code>data</code> → <code>options</code> (<code>[{value, text}]</code>) или <code>&lt;option&gt;</code> в <code>&lt;select&gt;</code>, <code>value</code> → <code>items</code>, <code>allowFreeEntries</code> → <code>create</code>, <code>maxSelection</code> → <code>maxItems</code>, <code>placeholder</code> - так же; <code>ms.getValue()</code> → <code>ts.getValue()</code>, событие <code>selectionchange</code> → <code>ts.on('change', …)</code>. Удалите пакет <code>magicsuggest-alpine</code> и его <code>overrides</code> из <code>package.json</code>, <code>i/scss/components/magicsuggest.scss</code>, <code>i/webpack/src/jQueryCompat.js</code> и их импорты в <code>index.ts</code>, правило <code>.form-control.ms-ctn</code> в <code>common.scss</code>. Пример - <a href="<?= SiteRoot('examples/tom_select') ?>">/examples/tom_select</a>.</p>
    </dd>
    <dt><code>_ajax_upload</code> + <code>_crop_image</code></dt>
    <dd>Загрузка файла по AJAX с прогрессом и, для картинок, обрезкой в окне (Cropper.js) - см. <a href="<?= SiteRoot('manual?p=extras') ?>#upload-crop">«Дополнительно → Загрузка картинок с обрезкой»</a>.</dd>
    <dt><code>_dev/xl_table</code>, <code>_dev/live_filter</code>, <code>_dev/autosize_inputs</code></dt>
    <dd>Таблица из Excel, фильтр списка на лету, растущие поля ввода.</dd>
    <dt><code>_dev/page_vue3_app_template</code></dt>
    <dd>Заготовка страницы с приложением на Vue 3.</dd>
</dl>
<p>Примеры использования многих из них - в разделе <a href="<?= SiteRoot('examples') ?>">«Компоненты»</a> (сами примеры открываются при <code>DEBUG_MODE=1</code>). Список задаётся в <code>core/config/examples.php</code>.</p>
