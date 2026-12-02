<?php

// Оборачиваем главный контент
$htmlAttrs = '';
array_filter(
    Config('html_container_attrs'),
    function ($v, $k) use (&$htmlAttrs) {
        $htmlAttrs .= " $k='{$v}'";
    },
    ARRAY_FILTER_USE_BOTH
);

// Стандартная шапка страницы: компонент задаёт Config('page_header', ['title' => ..., 'lead' => ..., 'back' => [...]]) —
// главный шаблон сам рисует шапку и оборачивает контент в .lp-section, страницам не нужно таскать разметку
$pageHeader = Config('page_header');

// Страницы-примеры (examples/<имя>): имя и группа берутся из core/config/examples.php,
// ссылка «назад» ведёт к списку компонентов
if (empty($pageHeader)) {
    $query = (string)Request::getInstance()->getQuery();
    if (preg_match('~^examples/([A-Za-z0-9_-]+)$~', $query, $matches)) {
        foreach (Config('examples') as $groupName => $items) {
            if (isset($items[$matches[1]])) {
                $pageHeader = [
                    'title' => $items[$matches[1]],
                    'back'  => ['link' => SiteRoot('examples'), 'text' => 'Все компоненты'],
                ];
                break;
            }
        }
    }
}

// Если мы в пользовательском кабинете, то у него ещё свой внутренний шаблон
if (IS_USER_CABINET) {
    ob_start();
    IncludeCom('user/_main_tpl', ['content' => $content]);
    $content = ob_get_clean();
}

// Заголовок вкладки: <h1> страницы выводит шапка (_main_tpl/page_header), а не контент, поэтому берём его оттуда
AutoTitle(!empty($pageHeader['title']) ? "<h1>{$pageHeader['title']}</h1>" : $content);
