<?php

// Уведомления пользователю для центра в шапке (шестерёнка, чат, заказ - источник не важен).
// Любая логика может добавить уведомление:
//   AddUserNotice($order->user_id, ['title' => 'Заказ оплачен', 'link' => $order->url(), 'type' => 'order']);
//   AddUserNotice($g_user, ['type' => 'chat', 'title' => 'Новое сообщение', 'message' => 'Привет!', 'link' => ...]);
function AddUserNotice($user, array $notice): int
{
    // Принимаем и модель пользователя, и id
    $userId = is_object($user) ? (int)($user->id ?? 0) : (int)$user;

    return NotificationModel::add($userId, $notice);
}
