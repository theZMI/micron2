<?php

/**
 * Уведомления пользователя для центра уведомлений в шапке.
 * Источник не важен: магазин, чаты, системные сообщения - любая логика зовёт AddUserNotice().
 */
class NotificationModel extends SiteModel
{
    // Типы влияют только на иконку: цвет и текст задаёт тот, кто создаёт уведомление
    public const TYPE_SYSTEM = 'system';
    public const TYPE_ORDER  = 'order';
    public const TYPE_CHAT   = 'chat';

    public function __construct($id = null)
    {
        parent::__construct('notifications', $id);
    }

    public function scheme()
    {
        return [
            'id'               => 'int',
            'user_id'          => 'int',
            'type'             => 'string',
            'title'            => 'string',
            'message'          => 'string',
            'link'             => 'string',
            'icon'             => 'string',
            'is_read'          => 'bool',
            'create_time'      => 'int',
            'last_update_time' => 'int',
        ];
    }

    public function createTable()
    {
        return $this->db->query(
            "CREATE TABLE IF NOT EXISTS ?# (
                `id` INT NOT NULL AUTO_INCREMENT,
                `user_id` INT NOT NULL,
                `type` VARCHAR(32) NOT NULL DEFAULT 'system',
                `title` VARCHAR(255) NOT NULL DEFAULT '',
                `message` TEXT,
                `link` VARCHAR(255) NOT NULL DEFAULT '',
                `icon` VARCHAR(64) NOT NULL DEFAULT '',
                `is_read` TINYINT(1) NOT NULL DEFAULT 0,
                `create_time` INT DEFAULT NULL,
                `last_update_time` INT DEFAULT NULL,
                KEY `by_user` (`user_id`, `is_read`, `create_time`),
                PRIMARY KEY (`id`)
            ) ENGINE = InnoDB",
            $this->table
        );
    }

    // Создать уведомление. $notice: title, message, link, icon, type
    public static function add(int $userId, array $notice): int
    {
        if (!$userId) {
            return 0;
        }

        $model              = new self();
        $model->user_id     = $userId;
        $model->type        = (string)($notice['type'] ?? self::TYPE_SYSTEM);
        $model->title       = mb_substr(trim((string)($notice['title'] ?? '')), 0, 255);
        $model->message     = (string)($notice['message'] ?? '');
        $model->link        = mb_substr(trim((string)($notice['link'] ?? '')), 0, 255);
        $model->icon        = mb_substr(trim((string)($notice['icon'] ?? '')), 0, 64);
        $model->is_read     = false;
        $model->create_time = time();

        return (int)$model->flush();
    }

    // Последние уведомления пользователя (для панели)
    public static function latest(int $userId, int $limit = 15): array
    {
        if (!$userId) {
            return [];
        }

        $limit = max(1, min(50, $limit));
        $db    = GetDefaultDb();
        $rows  = $db->select(
            "SELECT * FROM ?# WHERE `user_id` = ?d ORDER BY `create_time` DESC, `id` DESC LIMIT ?d",
            (new self())->table, $userId, $limit
        ) ?: [];

        $items = [];
        foreach ($rows as $row) {
            $items[] = [
                'id'          => (int)$row['id'],
                'type'        => (string)$row['type'],
                'title'       => (string)$row['title'],
                'message'     => (string)$row['message'],
                'link'        => (string)$row['link'],
                'icon'        => (string)$row['icon'],
                'is_read'     => (bool)$row['is_read'],
                'create_time' => (int)$row['create_time'],
            ];
        }

        return $items;
    }

    public static function unreadCount(int $userId): int
    {
        if (!$userId) {
            return 0;
        }

        return (int)GetDefaultDb()->selectCell(
            "SELECT COUNT(*) FROM ?# WHERE `user_id` = ?d AND `is_read` = 0",
            (new self())->table, $userId
        );
    }

    public static function markAllRead(int $userId): void
    {
        if (!$userId) {
            return;
        }

        GetDefaultDb()->query(
            "UPDATE ?# SET `is_read` = 1 WHERE `user_id` = ?d AND `is_read` = 0",
            (new self())->table, $userId
        );
    }

    public static function markRead(int $userId, int $id): void
    {
        if (!$userId || !$id) {
            return;
        }

        GetDefaultDb()->query(
            "UPDATE ?# SET `is_read` = 1 WHERE `user_id` = ?d AND `id` = ?d",
            (new self())->table, $userId, $id
        );
    }
}
