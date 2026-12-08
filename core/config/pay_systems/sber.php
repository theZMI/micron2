<?php

Config('pay_system_sber', [
    'connect'      => [
        'userName' => Env('PAY_SYSTEM_SBER_USERNAME'),
        'password' => Env('PAY_SYSTEM_SBER_PASSWORD'),
        // Пусто - боевой адрес Сбера. Для тестов: https://3dsec.sberbank.ru (Client::API_URI_TEST)
        'apiUri'   => (string)(Env('PAY_SYSTEM_SBER_API_URI') ?: Voronkovich\SberbankAcquiring\Client::API_URI),
    ],
    // Как принимать оплату (работает только при PAY_SYSTEM=sber): form - страница Сбера (карта и всё, что подключено
    // в магазине), sbp - QR-код СБП: покупатель сканирует его приложением банка. Для sbp в Сбере должен быть подключён СБП
    'method'       => strtolower(trim((string)Env('PAY_SYSTEM_SBER_METHOD', 'form'))) ?: 'form',
    'sbp'          => [
        'prefix'    => '/payment/rest/sbp/c2b/qr/dynamic/', // API динамического QR СБП (у Альфа-Банка тот же путь)
        'qr_width'  => 300, // Размер картинки QR на странице оплаты
        'qr_margin' => 10,
    ],
    'payment_name' => 'Покупка на сайте', // Название платежа для Сбер-а которым он подписывает письмо для юзера (указываем что-то логичное, например: Покупка билета на посещение национального парка)
    'tax_type'     => 0, // Ставка НДС для позиций чека (0 - без НДС)
    'driver'       => 'PaySystem\PaySystem_Sber',
]);
