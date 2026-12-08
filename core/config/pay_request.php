<?php

// Заявки на оплату без магазина (model/PaymentRequestModel.php, src|tpl/pay_request/*):
// форма -> платёж через PaySystem -> страница банка или QR СБП -> статус.
// Включается PAY_REQUEST_IS_ENABLED=true в .env. Для публичного сайта добавьте капчу и лимиты
Config('pay_request', [
    'is_enabled'        => filter_var(Env('PAY_REQUEST_IS_ENABLED', false), FILTER_VALIDATE_BOOLEAN),
    'currency'          => 'RUB',
    'min_amount'        => 100,       // 1 ₽ (в копейках)
    'max_amount'        => 100000000, // 1 000 000 ₽
    'requests_per_hour' => 10,        // Лимит заявок с одного IP (0 - без ограничения)
    // Кому писать об оплаченных заявках (через запятую). По умолчанию - те же, что у магазина
    'manager_emails'    => array_values(array_filter(array_map('trim', explode(',', (string)Env('SHOP_MANAGER_EMAILS', ''))))),
]);
