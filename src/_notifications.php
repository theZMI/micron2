<?php

// Центр уведомлений: JSON для панели в шапке.
// GET /_notifications - последние уведомления и число непрочитанных
// POST a=read_all | a=read&id=N - отметить прочитанными
// POST a=demo (DEBUG_MODE) - добавить демо-уведомление, чтобы посмотреть панель
Config('is_load_in_main_tpl', false);

$userId = IS_USER_AUTH ? (int)$g_user->id : 0;
$action = (string)Post('a');

if ($userId && $action === 'read_all') {
    NotificationModel::markAllRead($userId);
} elseif ($userId && $action === 'read' && Post('id')) {
    NotificationModel::markRead($userId, (int)Post('id'));
} elseif ($userId && $action === 'demo' && Env('DEBUG_MODE')) {
    AddUserNotice($userId, [
        'type'    => 'system',
        'title'   => 'Демо-уведомление',
        'message' => 'Так выглядит уведомление из любого модуля — магазина, чата или системное.',
        'link'    => SiteRoot('user/settings'),
        'icon'    => 'bi-bell',
    ]);
}

(new ApiResponse())->normal([
    'auth'   => (bool)$userId,
    'unread' => $userId ? NotificationModel::unreadCount($userId) : 0,
    'items'  => $userId ? NotificationModel::latest($userId) : [],
]);
