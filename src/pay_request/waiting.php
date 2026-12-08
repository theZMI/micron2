<?php

// Ждём ответа банка по заявке: pay_request/waiting&id=ID&key=KEY (сюда возвращает банк)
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

$payment = $request->getLastPayment();
if (!$payment->isExists()) {
    UrlRedirect::go($request->url('pay_request/pay'));
}

Config('page_header', ['title' => 'Заявка №' . $request->id]);

$msg = '';
try {
    $status = $payment->checkStatusInBank();
} catch (Throwable $e) {
    ToLog("Payment #{$payment->id}: can't get status: " . $e->getMessage());
    $status = PaymentModel::STATUS_WAITING;
    $msg    = MsgWarning('Не удалось узнать статус платежа в банке. Обновите страницу через минуту.');
}

if ($status === PaymentModel::STATUS_PAID) {
    UrlRedirect::go($request->url('pay_request/succeeded'));
}
if ($status === PaymentModel::STATUS_FAILED) {
    UrlRedirect::go($request->url('pay_request/failed'));
}

// Куда вернуть, если ещё не заплатил: по СБП - на страницу с QR, иначе - на страницу банка
$payUrl = PaySystem::getInstance()->isQrPayment() ? $request->url('pay_request/sbp') : (string)$payment->pay_link;
