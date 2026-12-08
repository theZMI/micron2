<?php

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

Config('page_header', ['title' => 'Оплата не прошла']);
