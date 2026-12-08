<?php

Config(['admin_menu_right', 'PUSH'], [
    'link'  => 'javascript:void(0)',
    'name'  => 'Для техников',
    'label' => '',
    'css'   => '',
    'list'  => [
        [
            'link' => SiteRoot('_admin/error_log'),
            'name' => 'Лог ошибок',
        ],
        [
            'link' => SiteRoot('_admin/admins'),
            'name' => 'Администраторы',
        ],
        [
            'link' => SiteRoot('_admin/tests/action_logger'),
            'name' => 'Журнал действий',
        ],
        [
            'link' => SiteRoot('_admin/tests/email_checker'),
            'name' => 'Отправить тестовое письмо',
        ],
        [
            'link' => SiteRoot('_cron/free_space_checker'),
            'name' => 'Проверить свободное место на сервере',
        ],
        [
            'link' => SiteRoot('_cron/db_backup'),
            'name' => 'Сделать backup БД',
        ],
        [
            'link' => SiteRoot('_cron/pay_system_check'),
            'name' => 'Проверить waiting-платежи',
        ],
        [
            'link' => SiteRoot('_cron/shop_cancel_unpaid'),
            'name' => 'Отменить брошенные неоплаченные заказы',
        ],
        [
            'link' => SiteRoot('_cron/shop_stock_notify'),
            'name' => 'Разослать «Товар снова в наличии»',
        ],
        [
            'link' => SiteRoot('_admin/extrapacker_info'),
            'name' => 'Информация по склеенным extraPacker-ом файлам',
        ],
        [
            'link' => SiteRoot('_admin/migrate'),
            'name' => 'Миграции БД',
        ],
        [
            'link' => SiteRoot('_admin/toggle_site_maintenance'),
            'name' => 'Закрыть/открыть сайт',
        ],
    ],
]);
