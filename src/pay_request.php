<?php

// Модуль заявок на оплату: /pay_request -> форма (src|tpl/pay_request/*)
if (empty(Config(['pay_request', 'is_enabled']))) {
    IncludeCom('404');
    ExitCom();
    return;
}
UrlRedirect::go(SiteRoot('pay_request/form'));
