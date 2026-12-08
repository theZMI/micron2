<?php

// Какую платёжную систему используем: PAY_SYSTEM=yookassa|sber (по умолчанию yookassa).
// Конфиги - core/config/pay_systems/*.php, ключи - в .env (PAY_SYSTEM_*)
$paySystem        = strtolower(trim((string)Env('PAY_SYSTEM', 'yookassa')));
$paySystemConfigs = [
    'yookassa' => 'pay_system_yookassa',
    'sber'     => 'pay_system_sber',
];
if ($paySystem === '') {
    $paySystem = 'yookassa'; // Пустое значение - как будто не задано
}
if (!isset($paySystemConfigs[$paySystem])) {
    // Опечатка в .env не должна ронять боевой сайт: пишем в лог и работаем через ЮKassa.
    // В DEBUG_MODE запрос остановится - так ошибку видно сразу (Config('stop_on_warnings'))
    trigger_error("PAY_SYSTEM: неизвестное значение '{$paySystem}' (ожидается yookassa или sber). Использую yookassa", E_USER_WARNING);
    $paySystem = 'yookassa';
}
Config('pay_system', Config($paySystemConfigs[$paySystem]));

// Обработчики смены статуса платежа (в них приходит PaymentModel). Платёж может быть по заказу магазина
// (shop_order_id) или по заявке на оплату (request_id, модуль pay_request)
Config(['pay_system', 'on_paid'], function (PaymentModel $payment) {
    if ((int)$payment->request_id > 0) {
        PaymentRequestModel::onPaymentPaid($payment);
        return;
    }
    ShopOrderModel::onPaymentPaid($payment);
});
Config(['pay_system', 'on_failed'], function (PaymentModel $payment) {
    if ((int)$payment->request_id > 0) {
        PaymentRequestModel::onPaymentFailed($payment);
        return;
    }
    ShopOrderModel::onPaymentFailed($payment);
});
