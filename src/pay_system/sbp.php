<?php

// Оплата по QR-коду СБП (PAY_SYSTEM_SBER_METHOD=sbp): показываем QR из ссылки платежа.
// Статус узнаём у банка при каждом открытии/обновлении страницы, окончательно - pay_system/waiting и крон
$order = ShopOrderModel::findForCurrentVisitor();
if (!$order) {
    IncludeCom('404');
    ExitCom();
    return;
}
if (!$order->canPay()) {
    UrlRedirect::go($order->url());
}

$payment = PaymentModel::getLastByShopOrderId($order->id);
if (!$payment->isExists() || $payment->is_done || $payment->pay_link === '' || !PaySystem::getInstance()->isQrPayment()) {
    UrlRedirect::go($order->url('pay_system/pay_form'));
}

// Пока страница открыта, спрашиваем банк: оплатил - уходим на страницу успеха
try {
    $status = $payment->checkStatusInBank();
    if ($status === PaymentModel::STATUS_PAID) {
        UrlRedirect::go($order->url('pay_system/succeeded'));
    }
    if ($status === PaymentModel::STATUS_FAILED) {
        UrlRedirect::go($order->url('pay_system/failed'));
    }
} catch (Throwable $e) {
    ToLog("Payment #{$payment->id}: can't get status: " . $e->getMessage());
}

// QR-картинку рисуем сами по ссылке СБП: файл кешируется в tmp/qrcodes (наружу его отдаёт .htaccess)
$qrConfig = (array)Config(['pay_system', 'sbp']);
$qrFile   = 'tmp/qrcodes/pay_' . (int)$payment->id . '.png';
if (!is_file(BASEPATH . $qrFile)) {
    CreateQrCode(
        $payment->pay_link,
        BASEPATH . $qrFile,
        (int)($qrConfig['qr_width'] ?? 300),
        (int)($qrConfig['qr_margin'] ?? 10)
    );
}
$qrUrl = is_file(BASEPATH . $qrFile) ? Root($qrFile) . '?mtime=' . filemtime(BASEPATH . $qrFile) : '';
