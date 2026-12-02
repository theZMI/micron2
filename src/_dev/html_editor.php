<?php

// Визуальный HTML-редактор (Jodit) вместо textarea. Параметры:
//   name   - имя поля формы (обязательно)
//   value  - HTML для правки
//   height - высота области редактирования, px (по умолчанию 300)
//   upload - разрешить загрузку картинок (по умолчанию - только для вошедшего админа, через _admin/editor_upload)
// Пример: IncludeCom('_dev/html_editor', ['name' => 'text', 'value' => $text, 'height' => 200])
// Редактор (i/webpack/src/HtmlEditor.js) - отдельный файл сборки, грузится только на страницах, где он есть.
// Без JS остаётся обычное поле с исходным HTML

$name   = (string)($name ?? '');
$value  = (string)($value ?? '');
$height = (int)($height ?? 300);
$upload = $upload ?? (defined('IS_ADMIN_AUTH') && IS_ADMIN_AREA && IS_ADMIN_AUTH);

$editorOptions = [
    'height'    => $height,
    'uploadUrl' => $upload ? SiteRoot('_admin/editor_upload') : '',
];
