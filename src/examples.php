<?php

// Список готовых компонентов и примеров (core/config/examples.php).
// Шапку и сетку странице даёт главный шаблон (_main_tpl/page_header)
Config('page_header', [
    'title' => 'Компоненты',
    'lead'  => 'Готовые блоки и примеры работы с движком: формы, таблицы, модальные окна, Vue 3, Excel, API. Код каждого примера находится в <code>src/examples</code> и <code>tpl/examples</code>.',
]);

$groups = Config('examples');

// Магазин выключен (IS_CATALOG_ACTIVE=false) - убираем его из списка модулей
if (!IsCatalogActive() && isset($groups['Модули']['/shop'])) {
    unset($groups['Модули']['/shop']);
    if (!$groups['Модули']) {
        unset($groups['Модули']);
    }
}

$isAvailable = (bool)Env('DEBUG_MODE'); // Примеры открываются только в режиме разработки