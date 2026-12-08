<?php

// Платёж может относиться не только к заказу магазина, но и к заявке на оплату (payment_requests).
// Новая таблица создастся моделью PaymentRequestModel, здесь - только колонка в уже существующих payments
return function ($db) {
    if (!Migrator::tableExists($db, 'payments')) {
        return; // Таблицу создаст PaymentModel - сразу с новым полем
    }
    if (!Migrator::columnExists($db, 'payments', 'request_id')) {
        $db->query("ALTER TABLE `payments` ADD `request_id` INT DEFAULT NULL AFTER `shop_order_id`");
    }
    $hasIndex = (bool)$db->selectCell(
        "SELECT COUNT(*) FROM information_schema.statistics WHERE table_schema = DATABASE() AND table_name = 'payments' AND index_name = 'request_id'"
    );
    if (!$hasIndex) {
        $db->query("ALTER TABLE `payments` ADD KEY `request_id` (`request_id`)");
    }
};
