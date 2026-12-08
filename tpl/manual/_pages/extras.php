
<h2>Уведомления пользователям</h2>
<?= DocCode(<<<'CODE'
    // Отправит по всем каналам, которые у пользователя подтверждены и включены. Вернёт число каналов, куда ушло
    SendNotice($user, 'Ваш заказ отправлен', ['telegram', 'email', 'sms']);
    CODE) ?>
<dl class="manual-defs">
    <dt>Почта</dt>
    <dd><code>SendMail()</code> через PHPMailer, ящик - <code>EMAIL_*</code> в <code>.env</code>. В debug-режиме письма пишутся в <code>tmp/sent_emails.txt</code>.</dd>
    <dt>SMS</dt>
    <dd>Через SMSC или SMS.ru (<code>SMSC_*</code>, <code>SMSRU_*</code>). При <code>ENV=local</code> не отправляются, а пишутся в <code>tmp/sms_mockup.log</code>.</dd>
    <dt>Telegram</dt>
    <dd>Бот с токеном <code>TELEGRAM_BOT_TOKEN</code>. Пользователь указывает свой Telegram в профиле и пишет боту <code>/start</code> - бот привязывает чат. Webhook - <code>/_telegram_bot_hook</code>, он принимает запросы только с заголовком <code>X-Telegram-Bot-Api-Secret-Token</code>, поэтому при подключении передайте <code>secret_token=TELEGRAM_WEBHOOK_SECRET</code> в <code>setWebhook</code>.</dd>
    <dt>Push</dt>
    <dd>Через OneSignal (<code>PUSH_ONESIGNAL_*</code>).</dd>
</dl>
<p>Проверить каждый канал можно в админке: «Для техников → Отправить тестовое письмо» и соседние пункты (<code>/_admin/tests/*</code>).</p>

<h3>Плашки на сайте (in-app)</h3>
<p>Помимо писем и SMS есть общий модуль всплывающих уведомлений — <code>i/webpack/src/Notifications.js</code>. Он не привязан к магазину: зовите его откуда угодно (чаты, заявки, фоновые задачи), контейнер на странице уже есть.</p>
<?= DocCode(<<<'CODE'
    Notifications.success('Добавлено в корзину', {action: {text: 'Оформить', href: '/shop/cart'}});
    Notifications.error('Товара не хватает на складе');
    Notifications.show({title: 'Новое сообщение', message: 'Привет! Как дела?', type: 'info', sticky: true});
    CODE, 'js') ?>
<p>Типы: <code>success</code>, <code>error</code>, <code>warning</code>, <code>info</code>. <code>timeout</code> — сколько миллисекунд висит плашка, <code>sticky: true</code> — не закрывать сама. Полоска внизу показывает остаток времени и останавливается при наведении, крестик закрывает. Одновременно видно не больше четырёх, стили — <code>i/scss/components/notifications.scss</code>.</p>

<h3>Центр уведомлений (колокольчик в шапке)</h3>
<p>Плашки — для «здесь и сейчас», а всё, что должно сохраниться, складывается в таблицу <code>notifications</code> через модель <code>NotificationModel</code>. Вошедшему пользователю в шапке виден колокольчик со счётчиком и панелью: непрочитанные подсвечены точкой, есть «Прочитать все», опрос раз в минуту.</p>
<?= DocCode(<<<'CODE'
    // Из магазина, чата, заявок — источник не важен
    AddUserNotice($g_user, [
        'type'    => 'chat',                       // system | order | chat — на иконку и логику не влияет
        'title'   => 'Новое сообщение',
        'message' => 'Привет! Как дела?',
        'link'    => SiteRoot('chat/12'),
        'icon'    => 'bi-chat-dots',
    ]);
    CODE, 'php') ?>
<ul>
    <li>API: <code>GET /_notifications</code> — список и число непрочитанных, <code>POST a=read_all</code> / <code>a=read&id=N</code> — отметить прочитанным (маршрут в <code>core/init/router.php</code>, компонент — <code>src/_notifications.php</code>).</li>
    <li>Панель: <code>i/webpack/src/NotificationCenter.js</code>, стили — <code>i/scss/components/notif_center.scss</code>, разметка — <code>tpl/_main_tpl/menu.php</code>.</li>
    <li>Заказы уже подключены: <code>ShopOrderModel::notify()</code> дублирует письмо покупателя в центр.</li>
    <li>В <code>DEBUG_MODE</code> можно создать демо-уведомление: POST <code>a=demo</code> на <code>/_notifications</code>.</li>
</ul>

<h2>Задачи по расписанию (cron)</h2>
<p>Задачи - обычные компоненты в <code>src/_cron</code>. Открыть их может админ или сервер по ключу <code>CRON_SECRET</code> (параметр <code>key</code> или заголовок <code>X-Cron-Key</code>):</p>
<?= DocCode(<<<'CODE'
    # crontab -e
    0 3 * * *   wget -qO- "https://site.ru/_cron/db_backup?key=CRON_SECRET"            # Бэкап БД в db_backups/
    */10 * * * * wget -qO- "https://site.ru/_cron/pay_system_check?key=CRON_SECRET"    # Зависшие платежи
    0 * * * *   wget -qO- "https://site.ru/_cron/shop_cancel_unpaid?key=CRON_SECRET"  # Брошенные заказы
    0 */6 * * * wget -qO- "https://site.ru/_cron/shop_import?key=CRON_SECRET"         # Импорт товаров
    0 9 * * *   wget -qO- "https://site.ru/_cron/free_space_checker?key=CRON_SECRET"  # Место на диске
    */30 * * * * wget -qO- "https://site.ru/_cron/shop_stock_notify?key=CRON_SECRET"   # «Товар снова в наличии»
    CODE, 'bash') ?>
<p>Своя задача - файл <code>src/_cron/имя.php</code>. Все задачи можно запустить вручную из админки («Для техников»).</p>

<h2>Капча и коды подтверждения</h2>
<ul>
    <li>Капча-картинка: <code>GenNewCaptchaCode()</code> и <code>CheckCaptchaCode(Post('captcha_code'))</code>, компонент <code>_dev/simple_captcha_code</code>. Код одноразовый - после проверки больше не подходит.</li>
    <li>Google reCAPTCHA: <code>CheckRecaptchaCode(Post('g-recaptcha-response'))</code>, ключи <code>RECAPTCHA_*</code>.</li>
    <li>Одноразовые коды (почта/SMS): <code>GeneratePinCode($user)</code>, <code>CheckPinCode($user, GetCodeFromForm())</code>, поля ввода - <code>_dev/pin_code_block</code>.</li>
</ul>

<h2>Мобильные приложения и PWA</h2>
<p>Сборки apk кладутся в папку <code>apps/</code> с номером версии в имени: <code>apps/1.0.9.apk</code>, <code>apps/1.0.10.apk</code>. Если приложений несколько - каждое в своей подпапке (<code>apps/courier/1.0.2.apk</code>) и дальше передаётся <code>app=courier</code>.</p>
<ul>
    <li><code>/get_app</code> - скачать последнюю версию. Папка <code>apps/</code> снаружи недоступна, а если задан <code>APP_DOWNLOAD_KEY</code>, скачать можно только по ссылке <code>/get_app?key=...</code>.</li>
    <li><code>api/v1.0/get_last_app_version</code> - номер последней версии, чтобы приложение само проверяло обновления. В коде - <code>GetLastAppVersion('courier')</code> (сравнение через <code>version_compare</code>, поэтому 1.0.10 новее 1.0.9).</li>
    <li>PWA: <code>_dev/pwa</code> в <code>&lt;head&gt;</code> (в движке уже подключён в главном шаблоне) и <code>_dev/network_status</code> в <code>&lt;body&gt;</code>. <code>manifest.json</code> и <code>service_worker.js</code> лежат в корне сайта и подключаются, только если файлы есть.</li>
    <li>Без сети service worker вместо ошибки браузера показывает <code>/offline</code> (<code>src|tpl/offline.php</code>): картинка вставляется в страницу как data-URI (<code>GetBase64FromImage()</code>), внешние файлы офлайн не грузятся. SW перехватывает только переходы по страницам сайта; о загрузке и ошибках он сообщает индикатору сети (<code>updateNetworkStatus()</code>).</li>
    <li>При <code>ENV=local</code> service worker не регистрируется (иначе кеш мешал бы правкам), а сам файл отдаёт Apache - <code>service_worker.js</code> есть в исключениях <code>.htaccess</code>.</li>
</ul>

<h2>Картинки на лету</h2>
<p>Если готового превью нет, движок сделает картинку нужного размера по запросу и закеширует её:</p>
<?= DocCode(<<<'CODE'
    <img src="/get_image?uri=upl/banner.jpg&w=600" alt="">
    <img src="/get_image?uri=upl/news/1.jpg&w=400&h=300" alt=""> <!-- ровно 400×300, лишнее обрезается по центру -->
    CODE, 'html') ?>
<ul>
    <li><code>h</code> можно не указывать: высота посчитается по пропорции, картинка не обрежется. Шире исходника картинка не станет.</li>
    <li>Превью складываются в <code>upl/thumbs/&lt;ширина&gt;x&lt;высота&gt;/&lt;тот же путь&gt;</code>, повторные запросы отдаёт Apache. Отдача - через <code>BrowserDataCache</code> (Last-Modified, ETag).</li>
    <li>Брать можно только из папок из <code>Config('image_resize')['dirs']</code> (по умолчанию <code>upl/</code>): через <code>uri</code> нельзя выйти за пределы <code>upl/</code> или подставить не-картинку. Исходник больше 40 Мпикс или 30 МБ отклоняется, <code>memory_limit</code> на время обработки поднимает <code>Uploader::ensureImageMemory()</code>.</li>
    <li>Из одной картинки можно сделать не больше <code>variants_per_file</code> размеров (по умолчанию 40): иначе перебором <code>w</code>/<code>h</code> можно забить диск превью. <code>0</code> - без ограничения.</li>
    <li>Настройки - <code>core/config/image_resize.php</code> (папки, размеры, качество). Компонент - <code>src/get_image.php</code>.</li>
</ul>
<p>Картинки товаров так гонять не нужно: они уменьшаются при загрузке (<code>ShopImage</code>) и лежат готовыми в <code>upl/shop/products/</code>.</p>

<h2>Журнал действий</h2>
<p>События посетителей пишутся в таблицу <code>action_logger</code> (модель <code>ActionLoggerModel</code>, таблица создаётся сама). Метка <code>$key</code> собирает события в группу, подробности - произвольный массив в JSON-поле <code>data</code>:</p>
<?= DocCode(<<<'CODE'
    AddActionLog('Оформление заказа', 'checkout', ['order_id' => $order->id, 'total' => $order->total_amount]);
    AL('Открыл карточку товара', 'product', ['id' => $product->id]); // короткий алиас
    CODE) ?>
<ul>
    <li>Вместе с событием сохраняются id пользователя (0 - гость) и текущий запрос (<code>GetQuery()</code>).</li>
    <li>Смотреть: админка «Для техников → Журнал действий». В коде - <code>ActionLoggerModel::getByKey('checkout')</code>, у записи - <code>-&gt;desc()</code> и <code>-&gt;getJsonData()</code>.</li>
    <li>Старые записи удаляются сами при записи: срок и частота уборки - <code>core/config/action_log.php</code> (по умолчанию 90 дней, проверка - раз в 100 записей).</li>
    <li>В журнал не пишем пароли, токены и лишние персональные данные: он для разбора действий, а не для хранения анкет.</li>
</ul>

<h2>Excel, QR-коды, геолокация</h2>
<ul>
    <li><code>ReadXL($file)</code> - прочитать Excel, <code>DownloadAsXL($rows, $name)</code> - отдать таблицу как Excel, компонент <code>_dev/xl_table</code> - показать таблицу.</li>
    <li><code>CreateQrCode($text [, $pathToSave])</code> - картинка QR-кода: вернёт PNG-данные или сохранит в файл (для отдачи снаружи предусмотрена папка <code>tmp/qrcodes</code>).</li>
    <li><code>GetLocationByIP()</code>, <code>GetCountries()</code>, <code>GetCoordinatesByAddress()</code> - геолокация (при <code>ENV=local</code> - тестовые данные).</li>
</ul>

<h2 id="upload-crop">Загрузка картинок с обрезкой</h2>
<p>Компонент <code>_ajax_upload</code> - поле выбора файла, которое сразу загружает файл по AJAX (<code>Uploader</code>, настройки - <code>core/config/uploader*.php</code>) и показывает прогресс. Имя готового файла попадает в скрытое поле <code>&lt;имя&gt;_rdy_name</code>. Для картинки после загрузки открывается окно обрезки <code>/_crop_image</code>.</p>
<?= DocCode(<<<'CODE'
    <?php
    ob_start();
    IncludeCom('_ajax_upload', [
        'uplName'       => 'photo',                          // Имя поля
        'uplConf'       => Config(['uploader', 'examples']), // Папка, типы, размер, превью (thumbs)
        'isImageUpload' => true,                             // Картинка: после загрузки - окно обрезки
        'defWidth'      => 640,                              // Пропорции рамки обрезки (640:480 = 4:3);
        'defHeight'     => 480,                              // без них рамка свободная
    ]);
    $uploadForm = ob_get_clean(); // Это отдельная <form> - выводите её вне своей формы
    CODE, 'php', 'src/examples/ajax_upload.php') ?>
<?= DocCode(<<<'CODE'
    <form method="post">
        <input type="hidden" name="photo_rdy_name" value="">
        <!-- После обрезки получит src нового превью 640x480 -->
        <img src="<?= Root('i/image/def_img_bg.png') ?>" class="is-photo-640x480-preview" alt="">
    </form>
    <?= $uploadForm ?>
    CODE, 'php', 'tpl/examples/ajax_upload.php') ?>
<ul>
    <li><b>Окно обрезки</b> - <code>tpl/_crop_image.php</code> открывается через Lightbox, рамку двигает <a href="https://github.com/fengyuanchen/cropperjs" target="_blank" rel="noopener">Cropper.js 2</a> (<code>i/webpack/src/ImageCrop.js</code>). Сам Cropper.js - отдельный файл <code>dist/cropper.js</code> (около 50 КБ), он загружается только при открытии окна. Рамка не выходит за картинку и прижимается к её краям, пропорции - из <code>defWidth</code>/<code>defHeight</code>. Цвета рамки - <code>--bs-primary</code>, фон - <code>--bs-secondary-bg</code>, поэтому окно работает в обеих темах.</li>
    <li><b>Сервер</b> - <code>src/_crop_image.php</code> получает <code>x</code>, <code>y</code>, <code>w</code>, <code>h</code> в пикселях исходной картинки, не даёт выйти за её края, режет файл (WideImage) и пересоздаёт превью из параметра <code>thumbs</code>. Обрезать можно только картинки из <code>upl/</code>: пользователю - только те, что он сам загрузил в этой сессии, админу - любые; маршрут открыт только вошедшим (<code>core/init/router.php</code>).</li>
    <li><b>После обрезки</b> картинки на странице с классами <code>.is-&lt;поле&gt;-&lt;w&gt;x&lt;h&gt;-preview</code> (превью нужного размера) и <code>.is-&lt;поле&gt;-preview</code> (сама картинка) получают новый <code>src</code>, окно закрывается, на <code>document</code> приходит событие <code>micron:image-cropped</code> (<code>event.detail</code>: <code>field</code>, <code>crop</code> - координаты, <code>previews</code>). Так админка магазина сама добавляет обрезанную картинку к товару.</li>
</ul>
<p>Раньше обрезкой занимался Jcrop 0.9.12 (2013 год). Перенос в проект: замените <code>src/_crop_image.php</code>, <code>tpl/_crop_image.php</code>, <code>tpl/_ajax_upload.php</code>, <code>i/scss/_dev/_crop_image.scss</code> и маршрут <code>/_crop_image</code> в <code>core/init/router.php</code>, добавьте <code>ImageCrop.js</code> в сборку (<code>npm install cropperjs</code>), удалите <code>tpl/_dev/jcrop.php</code>, <code>i/js/_dev/jcrop/</code>, <code>i/css/_dev/jcrop/</code> и <code>IncludeCom('_dev/jcrop')</code> из <code>tpl/_common_head.php</code>. Сервер теперь ждёт координаты в пикселях исходной картинки (поле <code>visible_w</code> больше не нужно). Пример - <a href="<?= SiteRoot('examples/ajax_upload') ?>">/examples/ajax_upload</a>.</p>

<h2>Обслуживание сайта</h2>
<ul>
    <li>«Закрыть/открыть сайт» в админке - посетители видят страницу технических работ, админы продолжают работать.</li>
    <li>Редирект с www или на www - <code>core/config/www_redirector.php</code>.</li>
    <li>Бэкапы БД - <code>/_cron/db_backup</code> и кнопка в админке, файлы в <code>db_backups/</code> (снаружи недоступна).</li>
</ul>