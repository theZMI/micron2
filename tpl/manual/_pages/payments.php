<p class="lead">Встроены две платёжные системы - ЮKassa и Сбер. Платёж создаётся через единый класс <code>PaySystem</code>, поэтому сменить банк можно одной строкой.</p>

<h2>Настройка</h2>
<ol>
    <li>Задайте ключи в <code>.env</code>: <code>PAY_SYSTEM_YOOKASSA_SHOP_ID</code> и <code>PAY_SYSTEM_YOOKASSA_PASSWORD</code> или <code>PAY_SYSTEM_SBER_USERNAME</code> и <code>PAY_SYSTEM_SBER_PASSWORD</code>.</li>
    <li>Выберите систему в <code>.env</code>: <code>PAY_SYSTEM=yookassa</code> или <code>PAY_SYSTEM=sber</code> (по умолчанию - ЮKassa). Значение читает <code>core/init/pay_system.php</code>, конфиги - <code>core/config/pay_systems/*.php</code>. Если в значении опечатка, в лог пишется предупреждение и сайт работает через ЮKassa; в <code>DEBUG_MODE</code> запрос останавливается, чтобы ошибку было видно сразу.</li>
    <li>Для тестового Сбера задайте адрес API: <code>PAY_SYSTEM_SBER_API_URI=https://3dsec.sberbank.ru</code> (пусто - боевой адрес). Иначе тестовые ключи уйдут на боевой API.</li>
    <li>Параметры чека (НДС, система налогообложения, признак предмета расчёта, мера количества по ФФД 1.2 - <code>send_measure</code> у ЮKassa) - в <code>core/config/pay_systems/*.php</code>. Количество бывает дробным (2.5 м), мера берётся из единицы товара, доставка идёт отдельной позицией-услугой.</li>
    <li>Укажите адрес уведомлений в личном кабинете банка: <code>https://site.ru/pay_system/notify</code>. В ЮKassa - «HTTP-уведомления», события <code>payment.succeeded</code> и <code>payment.canceled</code>; в Сбере - callback-уведомления.</li>
    <li>Добавьте в расписание сервера проверку зависших платежей: <code>/_cron/pay_system_check?key=CRON_SECRET</code>.</li>
</ol>
<div class="manual-note is-warning">
    <p>Если в <code>.env</code> локальной копии стоят боевые ключи, любая попытка оплаты создаёт настоящий платёж в банке. Для разработки используйте тестовый магазин ЮKassa или тестовые ключи Сбера.</p>
</div>

<h2>Путь покупателя</h2>
<div class="manual-flow">
    <span>pay_system/pay_form</span><i class="bi bi-arrow-right"></i>
    <span>страница банка</span><i class="bi bi-arrow-right"></i>
    <span>pay_system/waiting</span><i class="bi bi-arrow-right"></i>
    <span>succeeded / failed</span>
</div>
<p>Ссылку на оплату даёт сам заказ: <code>$order-&gt;url('pay_system/pay_form')</code>. Если прошлый платёж по заказу ещё ждёт оплаты, покупатель отправляется на него, а не создаётся новый.</p>

<h2>Оплата по QR-коду СБП</h2>
<p>У Сбера можно принимать оплату по СБП: поставьте в <code>.env</code> <code>PAY_SYSTEM_SBER_METHOD=sbp</code> (в кабинете Сбера у магазина должен быть подключён СБП). Тогда покупатель не уходит на страницу банка:</p>
<div class="manual-flow">
    <span>pay_system/pay_form</span><i class="bi bi-arrow-right"></i>
    <span>pay_system/sbp (QR)</span><i class="bi bi-arrow-right"></i>
    <span>pay_system/succeeded / failed</span>
</div>
<ol>
    <li><code>PaySystem_Sber::sendPaymentToBank()</code> регистрирует заказ как обычно, а потом просит у Сбера ссылку СБП (<code>getSbpDynamicQr()</code>) и кладёт её в <code>pay_link</code> платежа.</li>
    <li><code>pay_system/sbp</code> рисует QR-код из этой ссылки (<code>CreateQrCode()</code>, файл кешируется в <code>tmp/qrcodes/pay_&lt;id&gt;.png</code>) и показывает кнопки «Открыть в приложении банка» и «Я оплатил». Страница сама обновляется и уводит на <code>succeeded</code>, когда банк подтвердит оплату.</li>
    <li>Статус по-прежнему приходит тремя путями (возврат, <code>/pay_system/notify</code>, <code>/_cron/pay_system_check</code>), просто банк возвращает покупателя на <code>pay_system/waiting</code> после оплаты в приложении.</li>
</ol>
<?= DocCode(<<<'CODE'
    # .env
    PAY_SYSTEM=sber
    PAY_SYSTEM_SBER_METHOD=sbp
    PAY_SYSTEM_SBER_USERNAME="..."
    PAY_SYSTEM_SBER_PASSWORD="..."
    CODE, 'bash') ?>
<p>Параметры QR (размер картинки, отступ, префикс API) - в <code>core/config/pay_systems/sber.php</code> (<code>sbp</code>). Если СБП у магазина не подключён, Сбер вернёт ошибку - она попадёт в лог, а покупатель увидит сообщение «Не удалось связаться с платёжной системой».</p>
<div class="manual-note">
    <p>Для ЮKassa отдельный режим не нужен: при <code>payment_method = null</code> покупатель сам выбирает на её странице карту, СБП или SberPay.</p>
</div>

<h2>Как узнаём, что оплачено</h2>
<p>Статус платежа приходит тремя путями:</p>
<ol>
    <li>покупатель вернулся с сайта банка (<code>pay_system/waiting</code>);</li>
    <li>банк прислал уведомление на <code>/pay_system/notify</code>;</li>
    <li>крон <code>/_cron/pay_system_check</code> проверил зависшие платежи (есть и кнопка в админке).</li>
</ol>
<p>Уведомлению не верим на слово: статус всегда перепроверяется запросом к банку. Меняется он только через <code>PaymentModel::applyStatus()</code> атомарным запросом, поэтому обработчики оплаты выполняются ровно один раз, даже если все три пути сработали одновременно.</p>

<h2>Что происходит после оплаты</h2>
<p>Вызываются обработчики из настроек (в них приходит <code>PaymentModel</code>):</p>
<?= DocCode(<<<'CODE'
    Config(['pay_system', 'on_paid'],   [ShopOrderModel::class, 'onPaymentPaid']);   // Заказ оплачен, письма покупателю и менеджерам
    Config(['pay_system', 'on_failed'], [ShopOrderModel::class, 'onPaymentFailed']);
    CODE, 'php', 'core/init/pay_system.php') ?>
<p>Если оплата пришла по уже отменённому заказу (например, покупатель оплатил после автоотмены), заказ восстанавливается, а товар снова списывается со склада.</p>

<h2>Заявка на оплату без магазина</h2>
<p>Если магазин не нужен, а оплату принять надо (консультация, услуга, ремонт…), включите в <code>.env</code> <code>PAY_REQUEST_IS_ENABLED=true</code>. Оплата пойдёт через выбранную <code>PAY_SYSTEM</code> - отдельно ничего настраивать не нужно.</p>
<div class="manual-flow">
    <span>pay_request/form</span><i class="bi bi-arrow-right"></i>
    <span>pay_request/pay</span><i class="bi bi-arrow-right"></i>
    <span>банк или pay_request/sbp (QR)</span><i class="bi bi-arrow-right"></i>
    <span>waiting → succeeded / failed</span>
</div>
<ul>
    <li>Заявка: <code>PaymentRequestModel</code> (таблица <code>payment_requests</code>: название, сумма в копейках, контакты, комментарий, ключ доступа, IP). Реализует <code>IShopOrderModel</code>, поэтому оплачивается тем же <code>PaySystem</code>, что и заказы.</li>
    <li>Платёж: <code>PaymentModel</code>, у него заполняется <code>request_id</code> (миграция <code>0012</code>). Общие обработчики в <code>core/init/pay_system.php</code> различают заявку и заказ по <code>request_id</code>; письма - покупателю и на <code>SHOP_MANAGER_EMAILS</code>.</li>
    <li>Список заявок - в админке «Магазин → Заявки на оплату» (<code>/_admin/pay_requests</code>).</li>
    <li>Настройки - <code>core/config/pay_request.php</code>: валюта, минимальная/максимальная сумма, лимит заявок с одного IP, кому писать.</li>
    <li>Защита: одноразовый токен формы, лимит заявок с IP, ключ в ссылке (<code>$request-&gt;url()</code>). Для публичного сайта добавьте капчу.</li>
</ul>
<p>Пример - <a href="<?= SiteRoot('examples') ?>">/examples</a>, пункт «Заявка на оплату» (появляется при включённом модуле).</p>

<h2>Свой тип заказа</h2>
<p>Оплачивать можно не только заказы магазина, но и, например, подписки или билеты. Реализуйте интерфейс <code>IShopOrderModel</code>:</p>
<?= DocCode(<<<'CODE'
    interface IShopOrderModel
    {
        public function getId(): int;
        public function getTotalAmount(): int;   // В копейках
        public function getCurrency(): string;  // RUB, USD...
        public function getPayItems(): array;   // Позиции для чека (price и amount - в копейках)
        public function getCustomer(): array;   // Почта/телефон покупателя для чека
        public function getPayBackUrl(): string; // Куда вернуть покупателя после оплаты
    }
    CODE) ?>
<p>Создайте платёж через <code>PaySystem::getInstance()-&gt;createPayment($order, new PaymentModel())</code> (метод вернёт адрес страницы банка) и поменяйте обработчики <code>on_paid</code> / <code>on_failed</code> на свои.</p>
