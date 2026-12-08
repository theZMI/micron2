<?php

// Оплата заявки: pay_request/pay&id=ID&key=KEY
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

$msg = '';
if (Post('is_set')) {
    try {
        $lastPayment = $request->getLastPayment();
        if ($lastPayment->isExists() && !$lastPayment->is_done) {
            if ($lastPayment->checkStatusInBank() === PaymentModel::STATUS_PAID) {
                UrlRedirect::go($request->url('pay_request/succeeded'));
            }
            if ($lastPayment->pay_link !== '') {
                // Прошлый платёж ещё ждёт оплаты - отправляем на него, а не создаём новый
                UrlRedirect::go(PaySystem::getInstance()->isQrPayment() ? $request->url('pay_request/sbp') : $lastPayment->pay_link);
            }
        }

        $payment = new PaymentModel();
        $payment->request_id = (int)$request->id; // Обработчик поймёт, что платёж - по заявке, ещё до flush
        $bankUrl = PaySystem::getInstance()->createPayment($request, $payment);

        // createPayment() записал номер заявки в shop_order_id (интерфейс общий) - переносим в request_id
        $payment->shop_order_id = null;
        $payment->flush();

        $isQrPayment = PaySystem::getInstance()->isQrPayment();
        UrlRedirect::go($isQrPayment ? $request->url('pay_request/sbp') : $bankUrl);
    } catch (Throwable $e) {
        ToLog("Payment request #{$request->id}: can't create payment: " . $e->getMessage());
        $msg = MsgErr('Не удалось связаться с платёжной системой. Попробуйте ещё раз через несколько минут.');
    }
}
