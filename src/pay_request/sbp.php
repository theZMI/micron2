<?php

// Оплата заявки по QR-коду СБП: pay_request/sbp&id=ID&key=KEY
$config = Config('pay_request');
if (empty($config['is_enabled'])) {
    IncludeCom('404');
    ExitCom();
    return;
}

$request = PaymentRequestModel::findForCurrentVisitor();
if (!$request) {
    IncludeCom('404');
    ExitCom();
    return;
}
if ($request->status === PaymentRequestModel::STATUS_PAID) {
    UrlRedirect::go($request->url('pay_request/succeeded'));
}
if (!$request->canPay()) {
    UrlRedirect::go($request->url());
}

Config('page_header', ['title' => 'Оплата заявки №' . $request->id]);

$payment = $request->getLastPayment();
if (!$payment->isExists() || $payment->is_done || $payment->pay_link === '' || !PaySystem::getInstance()->isQrPayment()) {
    UrlRedirect::go($request->url('pay_request/pay'));
}

// Пока страница открыта, спрашиваем банк: оплатил - уходим на страницу успеха
try {
    $status = $payment->checkStatusInBank();
    if ($status === PaymentModel::STATUS_PAID) {
        UrlRedirect::go($request->url('pay_request/succeeded'));
    }
    if ($status === PaymentModel::STATUS_FAILED) {
        UrlRedirect::go($request->url('pay_request/failed'));
    }
} catch (Throwable $e) {
    ToLog("Payment #{$payment->id}: can't get status: " . $e->getMessage());
}

// QR-картинку рисуем сами по ссылке СБП: файл кешируется в tmp/qrcodes (наружу его отдаёт .htaccess)
$qrConfig = (array)Config(['pay_system', 'sbp']);
$qrFile   = 'tmp/qrcodes/pay_request_' . (int)$request->id . '.png';
if (!is_file(BASEPATH . $qrFile) || filemtime(BASEPATH . $qrFile) < (int)$payment->pay_time) {
    CreateQrCode(
        $payment->pay_link,
        BASEPATH . $qrFile,
        (int)($qrConfig['qr_width'] ?? 300),
        (int)($qrConfig['qr_margin'] ?? 10)
    );
}
$qrUrl = is_file(BASEPATH . $qrFile) ? Root($qrFile) . '?mtime=' . filemtime(BASEPATH . $qrFile) : '';
