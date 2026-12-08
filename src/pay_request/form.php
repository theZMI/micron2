<?php

// Заявка на оплату без магазина: форма (PAY_REQUEST_IS_ENABLED=true в .env)
$config = Config('pay_request');
if (empty($config['is_enabled'])) {
    IncludeCom('404');
    ExitCom();
    return;
}

Config('page_header', [
    'title' => 'Оплата',
    'lead'  => 'Оставьте заявку - после этого можно оплатить картой или по СБП.',
]);

$form = [
    'title'   => trim((string)Post('title', '')),
    'amount'  => trim((string)Post('amount', '')),
    'name'    => trim((string)Post('name', defined('IS_USER_AUTH') && IS_USER_AUTH ? (string)$g_user->full_name : '')),
    'email'   => trim((string)Post('email', defined('IS_USER_AUTH') && IS_USER_AUTH ? (string)$g_user->email : '')),
    'phone'   => trim((string)Post('phone', defined('IS_USER_AUTH') && IS_USER_AUTH ? (string)$g_user->phone : '')),
    'comment' => trim((string)Post('comment', '')),
];

// Одноразовый токен формы: без него двойной submit создаст две заявки
if (!SessionManager::has('pay_request_token')) {
    SessionManager::set('pay_request_token', bin2hex(random_bytes(16)));
}
$formToken = (string)SessionManager::get('pay_request_token');

$msg = '';
if (Post('is_set')) {
    $errs = [];
    if ($formToken === '' || !hash_equals($formToken, (string)Post('request_token'))) {
        $errs[] = 'Форма устарела: обновите страницу и попробуйте снова';
    }

    $amount = ShopKopecks($form['amount']);
    if (mb_strlen($form['title']) < 3) {
        $errs[] = 'Укажите, за что оплата (минимум 3 символа)';
    }
    if ($amount === null || $amount <= 0) {
        $errs[] = 'Укажите сумму цифрами, например 1 500';
    } elseif ($amount < (int)$config['min_amount'] || $amount > (int)$config['max_amount']) {
        $errs[] = 'Сумма должна быть от ' . ShopPrice((int)$config['min_amount']) . ' до ' . ShopPrice((int)$config['max_amount']);
    }
    if (!IsValidEmail($form['email'])) {
        $errs[] = 'Укажите правильный e-mail: на него придёт подтверждение';
    }
    if ($form['phone'] !== '' && !IsValidPhone($form['phone'])) {
        $errs[] = 'Неправильный телефон';
    }

    $limit = (int)$config['requests_per_hour'];
    if ($limit > 0 && PaymentRequestModel::countRecentByIp(GetClientIP(), 3600) >= $limit) {
        $errs[] = 'Слишком много заявок с этого адреса. Попробуйте позже';
    }

    if ($errs) {
        $msg = MsgErr(implode('<br>', $errs));
    } else {
        // Токен съедаем до создания заявки: повторная отправка формы уже не пройдёт
        SessionManager::delete('pay_request_token');
        $request = PaymentRequestModel::create([
            'title'   => $form['title'],
            'amount'  => $amount,
            'name'    => $form['name'],
            'email'   => $form['email'],
            'phone'   => $form['phone'] !== '' ? PhoneFilter($form['phone']) : '',
            'comment' => $form['comment'],
        ]);
        UrlRedirect::go($request->url('pay_request/pay'));
    }
}

// Ошибка или показ формы - выдаём новый токен, чтобы страницу можно было отправить снова
if (!SessionManager::has('pay_request_token')) {
    SessionManager::set('pay_request_token', $formToken = bin2hex(random_bytes(16)));
}
