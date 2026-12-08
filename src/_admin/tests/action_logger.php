<?php

// Демонстрация журнала действий: по кнопке пишем событие и показываем все записи этой метки.
// Сам журнал - AddActionLog() (core/func/action_log.php) и model/ActionLoggerModel.php
$groupKey = 'test';

if (Post('is_set')) {
    AddActionLog('Проверка журнала: ' . FormatDate(time()), $groupKey, [
        'проверка' => 'журнал действий',
        'уровень'  => 'админка',
    ]);
    UrlRedirect::go(GetCurUrl());
}

$logEntries = ActionLoggerModel::getByKey($groupKey, 30);
