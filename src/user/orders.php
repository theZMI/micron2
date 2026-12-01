<?php

// Заказы пользователя: заголовок страницы
Config('page_header', [
    'title' => 'Мои заказы',
    'lead'  => 'История заказов и их статусы.',
]);

$orders = (new ShopOrderModel())->getListByUserId((int)$g_user->id);
