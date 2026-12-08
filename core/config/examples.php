<?php

// Готовые компоненты и примеры работы с движком: страница /examples («Компоненты» в меню).
// Ключ - компонент в src/examples + tpl/examples. Сами примеры открываются только при DEBUG_MODE=1 (см. core/init/router.php)
// Ключ с «/» в начале - готовый модуль сайта по этому адресу (например, /shop): открывается всегда, не только в DEBUG_MODE
// Модуль заявок на оплату показываем, только если он включён в .env (проверяем Env: pay_request.php ещё не загружен)
$examplesModules = ['/shop' => 'Интернет-магазин'];
if (filter_var(Env('PAY_REQUEST_IS_ENABLED', false), FILTER_VALIDATE_BOOLEAN)) {
    $examplesModules['/pay_request'] = 'Заявка на оплату (ЮKassa/СБП)';
}

Config('examples', [
    'Модули' => $examplesModules,
    'Формы и ввод данных' => [
        'ajax_form'            => 'Ajax-формы',
        'ajax_upload'          => 'Загрузка файлов через Ajax',
        'datepicker'           => 'Выбор даты',
        'timepicker'           => 'Выбор времени',
        'masks'                => 'Маски ввода (IMask): телефон, дата, сумма',
        'tom_select'           => 'Select с поиском и множественным выбором (Tom Select)',
        'yandex_address_input' => 'Ввод адреса с подсказками Яндекса',
        'pwd_shower'           => 'Показать / скрыть пароль',
        'simple_captcha'       => 'Капча',
    ],
    'Вывод данных' => [
        'formats'          => 'Форматы вывода: даты, суммы, время',
        'round_to'         => 'Округление чисел и времени',
        'number_format_js' => 'Функция number_format() на JS',
        'messages'         => 'Сообщения MsgOk, MsgErr в формах',
        'pagesbar'         => 'Постраничная навигация',
        'live_filter'      => 'Фильтры таблицы как в Excel',
        'label_as_timer'   => 'Метки-таймеры',
        'code_highlight'   => 'Подсветка кода',
        'qr'               => 'QR-коды',
    ],
    'Интерфейс' => [
        'buttons'           => 'Кнопки и группы кнопок',
        'carousel_hovering' => 'Карусель, листающаяся при наведении',
        'ios_switches'      => 'Переключатели в стиле iOS',
        'lightbox'         => 'Модальное окно и галерея',
        'jqueryui'         => 'jQuery UI: слайдер, сортировка, перетаскивание, автодополнение…',
        'scroll_to'        => 'Плавная прокрутка к элементу',
        'vue3_app'         => 'Приложение на Vue 3',
        'vue3_default_app' => 'Приложение на Vue 3 со стандартным шаблоном',
        'mobile_detector'  => 'Определение мобильного устройства',
    ],
    'Данные и файлы' => [
        'micron_cache'    => 'Кеширование значений',
        'mockup_models'   => 'Модели-заглушки с тестовыми данными',
        'session_manager' => 'Работа с сессией',
        'xl'              => 'Чтение и выгрузка Excel',
        'force_download'  => 'Отдача файла на скачивание',
        'geo'             => 'Геолокация',
    ],
    'Движок' => [
        'api'           => 'REST API',
        'router'        => 'Роутинг',
        'url_redirect'  => 'Редиректы',
        'gen_db_error'  => 'Ошибка в запросе к БД (проверка логов)',
        'gen_php_error' => 'Ошибка в PHP-коде (проверка логов)',
    ],
]);