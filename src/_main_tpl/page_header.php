<?php

// Стандартная шапка страницы (tpl/_main_tpl/page_header.php). Выводит главный шаблон, если страница
// задала Config('page_header', [...]) — или если это страница-пример (examples/<имя>).
//   title - заголовок страницы (обязателен)
//   lead  - подпись под заголовком, можно HTML
//   back  - ссылка «назад»: ['link' => SiteRoot('examples'), 'text' => 'Все компоненты']
$title = (string)($title ?? '');
$lead  = (string)($lead ?? '');
$back  = $back ?? [];

if ($title === '') {
    ExitCom();
}
