<?php

// Заявки на оплату без магазина: список и переход к заявке (модуль pay_request, включается в .env)
$list        = PaymentRequestModel::getPage(200);
$statuses    = PaymentRequestModel::getStatuses();
$payStatuses = PaymentModel::getStatuses();

$tableHeader           = ['№', 'Дата', 'Заявка', 'Покупатель', 'E-mail', 'Сумма', 'Статус', 'Платёж'];
$tableHeaderEnd        = '<th width="1%">Действия</th>';
$tableHeaderEndFilters = '<td></td>';
$colWidths             = ['№' => '60', 'Заявка' => 'auto'];
$tableData             = [];
$tableDataEnd          = [];
foreach ($list as $v) {
    $payment = $v->getLastPayment();
    $tableData[$v->id] = [
        $v->id,
        date('d.m.Y H:i', $v->create_time),
        $v->title,
        $v->customer_name,
        $v->customer_email,
        ShopPrice((int)$v->amount),
        $statuses[$v->status] ?? $v->status,
        $payment->isExists() ? ($payStatuses[$payment->status] ?? $payment->status) : '—',
    ];
    $tableDataEnd[$v->id] = '<td width="1%" class="text-center"><a href="' . htmlspecialchars($v->url('pay_request/waiting')) . '" class="btn btn-sm btn-primary rounded-pill default-click" title="Открыть"><i class="bi bi-eye-fill"></i></a></td>';
}
$defaultTableValues = [];
$tableFilters       = [
    'Заявка' => 'input',
    'E-mail' => 'input',
    'Статус' => 'select',
];
