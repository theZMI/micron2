<?php

// Главная — лендинг на всю ширину: главный шаблон не оборачивает её в .container
Config('is_full_width_page', true);
// Главная: данные лендинга движка. Вёрстка — tpl/home.php, стили — i/scss/home_page.scss.
// Тексты держим здесь, чтобы шаблон оставался разметкой.

// Возможности
$features = [
    [
        'icon'  => 'bi-boxes',
        'title' => 'Компонентная модель',
        'text'  => 'Компонент — это пара файлов: src с данными и tpl с разметкой. Любой блок можно вызвать из любого шаблона через IncludeCom().',
        'tags'  => ['HMVC', 'IncludeCom', 'повторное использование'],
    ],
    [
        'icon'  => 'bi-signpost-split',
        'title' => 'Роутинг и middleware',
        'text'  => 'Адрес /a/b открывает компонент a/b без записи в конфиге. Для сложных случаев — явные маршруты, группы и middleware с проверкой прав.',
        'tags'  => ['SimpleRouter', 'ЧПУ', 'middleware'],
    ],
    [
        'icon'  => 'bi-database',
        'title' => 'Модели и миграции',
        'text'  => 'Модель описывает поля и типы: таблица создаётся сама, значения приводятся при чтении, а изменения структуры применяют миграции.',
        'tags'  => ['MySQL', 'DbSimple', 'миграции'],
    ],
    [
        'icon'  => 'bi-grid-1x2',
        'title' => 'Готовые модули',
        'text'  => 'Админка, вход пользователей по коду из письма, магазин с корзиной и избранным, приём оплаты через ЮKassa и Сбер. Всё можно выключить.',
        'tags'  => ['админка', 'магазин', 'оплата'],
    ],
    [
        'icon'  => 'bi-filetype-scss',
        'title' => 'Сборка ассетов',
        'text'  => 'SCSS и TypeScript собирает webpack, CSS и JS из компонентов склеивает ExtraPacker — на выходе один файл с отметкой времени вместо десятка запросов.',
        'tags'  => ['SCSS', 'TypeScript', 'Vue 3'],
    ],
    [
        'icon'  => 'bi-shield-check',
        'title' => 'Безопасность и отладка',
        'text'  => 'Проверка CSRF, экранирование вывода, лимиты попыток входа, debug-панель с запросами и логи ошибок в админке.',
        'tags'  => ['CSRF', 'debug-панель', 'логи'],
    ],
];

// Как начать работать
$steps = [
    [
        'icon'  => 'bi-download',
        'title' => 'Склонируйте заготовку',
        'text'  => 'composer install, файл .env — и сайт поднимается в Docker командой make start: Apache, MySQL и phpMyAdmin.',
    ],
    [
        'icon'  => 'bi-file-earmark-code',
        'title' => 'Создайте файлы компонента',
        'text'  => 'Два файла с одним и тем же путём: src/home.php — код страницы, tpl/home.php — разметка. Языковой файл lang/ru/home.php нужен, если страница переводится.',
    ],
    [
        'icon'  => 'bi-braces',
        'title' => 'Опишите данные',
        'text'  => 'Код и шаблон — один компонент с общей областью видимости: переменные из src сразу видны в tpl, передавать их отдельно не нужно. Параметры через IncludeCom() — только когда компонент вызывают из другого шаблона.',
    ],
    [
        'icon'  => 'bi-check2-circle',
        'title' => 'Откройте адрес',
        'text'  => 'Страница /home откроется сразу — роутер соберёт её из файлов. Ошибка в имени даёт стандартную 404, а не белую страницу.',
    ],
];

// Счётчик разделов для блока «Документация» — считаем по тому же конфигу, что и сам мануал
$manualGroups = Config('manual_groups');
$manualMeta   = Config('manual_groups_meta');
$manualCount  = count(array_merge(...array_values($manualGroups)));

// Блок «Документация»: группы разделов со ссылкой на первый раздел
$docs = [];
foreach ($manualGroups as $group => $pages) {
    $first = array_key_first($pages);
    $docs[] = [
        'title' => $group,
        'icon'  => $manualMeta[$group]['icon'] ?? 'bi-book',
        'text'  => $manualMeta[$group]['text'] ?? '',
        'count' => count($pages),
        'link'  => $first === 'intro' ? SiteRoot('manual') : SiteRoot('manual&p=' . $first),
    ];
}