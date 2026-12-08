<?php

/**
 * Записать действие посетителя в журнал (model/ActionLoggerModel.php).
 * $key - общая метка события: по ней записи группируются (например, 'checkout' или 'payment').
 * $extra - любые подробности в JSON (id заказа, сумма...). Личные данные и секреты сюда не пишем.
 */
function AddActionLog(string $desc, ?string $key = null, array $extra = []): int
{
    return ActionLoggerModel::add($desc, $key, $extra);
}

// Короткий алиас для мест, где важна каждая строка
function AL(string $desc, ?string $key = null, array $extra = []): int
{
    return AddActionLog($desc, $key, $extra);
}
