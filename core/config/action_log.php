<?php

// Журнал действий посетителей (AddActionLog(), model/ActionLoggerModel.php, админка: Техникам -> Журнал действий).
// Таблица не растёт бесконечно: при записи с вероятностью 1/cleanup_probability удаляются записи старше ttl_days
Config('action_log', [
    'ttl_days'            => 90,
    'cleanup_probability' => 100,
]);
