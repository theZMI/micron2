<?php

/**
 * Журнал действий посетителей: кто, какой запрос и когда (AddActionLog(), core/func/action_log.php).
 * Подробности события - в JSON-поле data (JsonFieldTrait), $key - метка для группировки.
 */
class ActionLoggerModel extends SiteModel
{
    use JsonFieldTrait;

    public function scheme()
    {
        return [
            'id'               => 'int',
            'user_id'          => 'int',
            'group_key'        => 'string',
            'query'            => 'string',
            'data'             => 'string',
            'create_time'      => 'int',
            'last_update_time' => 'int',
        ];
    }

    public function createTable()
    {
        return $this->db->query(
            "CREATE TABLE IF NOT EXISTS ?# (
                `id` INT NOT NULL AUTO_INCREMENT,
                `user_id` INT NOT NULL DEFAULT 0,
                `group_key` VARCHAR(100) NOT NULL DEFAULT '',
                `query` VARCHAR(255) DEFAULT NULL,
                `data` TEXT DEFAULT NULL,
                `create_time` INT DEFAULT 0,
                `last_update_time` INT DEFAULT 0,
                KEY `group_key` (`group_key`),
                KEY `user_id` (`user_id`),
                KEY `create_time` (`create_time`),
                PRIMARY KEY (`id`)
            ) ENGINE = InnoDB",
            $this->table
        );
    }

    public function __construct($id = null)
    {
        parent::__construct('action_logger', $id);
    }

    public function jsonFieldName(): string
    {
        return 'data';
    }

    // Текст события (он же - заголовок в списке)
    public function desc(): string
    {
        return (string)$this->getJsonValue('desc', '');
    }

    public static function add(string $desc, ?string $key = null, array $extra = []): int
    {
        global $g_user;

        $model          = new self();
        $model->user_id = $g_user && $g_user->isAuth() ? (int)$g_user->id : 0;
        $model->group_key = mb_substr((string)$key, 0, 100);
        $model->query   = mb_substr(GetQuery(), 0, 255);
        $model->setJsonData(['desc' => $desc] + $extra);

        $id = (int)$model->flush();
        self::cleanupOccasionally();
        return $id;
    }

    // Записи одной метки от новых к старым
    public static function getByKey(string $key, int $limit = 100): array
    {
        $ids = GetDefaultDb()->selectCol(
            "SELECT `id` FROM `action_logger` WHERE `group_key` = ? ORDER BY `id` DESC LIMIT ?d",
            $key,
            $limit
        );
        return array_map(fn($id) => new self($id), $ids ?: []);
    }

    public static function cleanup(int $ttlDays): int
    {
        if ($ttlDays <= 0) {
            return 0;
        }
        return (int)GetDefaultDb()->query(
            "DELETE FROM `action_logger` WHERE `create_time` < ?d",
            time() - $ttlDays * 86400
        );
    }

    // Чистим редко (раз в cleanup_probability записей), чтобы не делать DELETE на каждое событие
    private static function cleanupOccasionally(): void
    {
        $probability = max(1, (int)Config(['action_log', 'cleanup_probability']));
        if (random_int(1, $probability) === 1) {
            self::cleanup((int)Config(['action_log', 'ttl_days']));
        }
    }
}
