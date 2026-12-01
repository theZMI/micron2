<?php

// Документация движка: /manual?p=раздел. Текст разделов - tpl/manual/_pages/{раздел}.php
// Список разделов — в core/config/manual.php (его же использует главная для блока «Документация»).
// Шапку и сетку странице даёт главный шаблон (_main_tpl/page_header)
$groups = Config('manual_groups');
$pages  = array_merge(...array_values($groups));
$page   = (string)Get('p', 'intro');
if (!isset($pages[$page])) {
    IncludeCom('404');
    ExitCom();
    return;
}

$keys  = array_keys($pages);
$index = array_search($page, $keys, true);
$prev  = $index > 0 ? $keys[$index - 1] : null;
$next  = $keys[$index + 1] ?? null;
$url   = fn(string $p) => $p === 'intro' ? SiteRoot('manual') : SiteRoot("manual&p={$p}");

// Группа, к которой относится открытый раздел: её показываем в шапке страницы
$groupName = '';
foreach ($groups as $name => $groupPages) {
    if (isset($groupPages[$page])) {
        $groupName = $name;
        break;
    }
}

$g_lang['m_title'] = $pages[$page] . ' // Документация Micron';

// Заголовок страницы: раздел, группа и ссылка на оглавление
Config('page_header', [
    'title' => $pages[$page],
    'lead'  => ($groupName ? $groupName . ' · ' : '') . count($pages) . ' разделов · <a href="' . SiteRoot('manual') . '">оглавление</a>',
]);