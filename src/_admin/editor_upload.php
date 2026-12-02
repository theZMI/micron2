<?php

// Загрузка картинок из визуального редактора (Jodit, компонент _dev/html_editor).
// Доступ - только админу: маршрут /_admin/* закрыт AdminAuthMiddleware, запросы с чужих сайтов отсекает проверка CSRF (CommonMiddleware).
// Ответ - в формате загрузчика Jodit: {success, data: {files, isImages, baseurl, messages}} с настоящим HTTP-статусом
Config('is_load_in_main_tpl', false);

$answer = function (int $code, array $files = [], string $error = ''): void {
    header(Php::status($code));
    header('Content-Type: application/json; charset=utf-8');
    die(json_encode([
        'success' => $error === '',
        'data'    => [
            'files'    => $files,
            'isImages' => array_fill(0, count($files), true),
            'baseurl'  => '',
            'messages' => $error === '' ? [] : [$error],
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
};

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    $answer(405, [], 'Загрузка - только POST-запросом');
}

$conf     = Config('html_editor');
$maxSize  = (int)$conf['upload_max_size'];
$allowed  = $conf['upload_types'];
$typeExts = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'];

// Jodit шлёт файлы полями files[0], files[1]... - в PHP это один $_FILES['files'] с массивами
$upload = $_FILES['files'] ?? null;
if (!is_array($upload) || !is_array($upload['tmp_name'] ?? null) || !$upload['tmp_name']) {
    // Файл больше post_max_size PHP отбрасывает целиком - $_FILES пустой
    $answer(400, [], 'Файл не получен (возможно, он больше ' . ini_get('post_max_size') . ')');
}
if (count($upload['tmp_name']) > (int)$conf['upload_max_files']) {
    $answer(400, [], "За раз можно загрузить не больше {$conf['upload_max_files']} картинок");
}

// Сначала проверяем все файлы, сохраняем - только если подошли все
$checked = [];
foreach ($upload['tmp_name'] as $i => $tmpName) {
    $name  = (string)($upload['name'][$i] ?? '');
    $error = (int)($upload['error'][$i] ?? UPLOAD_ERR_NO_FILE);
    $size  = (int)($upload['size'][$i] ?? 0);

    if (in_array($error, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || $size > $maxSize) {
        $answer(413, [], "Картинка «{$name}» больше " . round($maxSize / 1024 / 1024, 1) . ' МБ');
    }
    if ($error !== UPLOAD_ERR_OK || !is_uploaded_file($tmpName)) {
        $answer(400, [], "Не удалось загрузить «{$name}»");
    }
    // Тип - по содержимому файла: расширение в имени можно подделать
    $info = @getimagesize($tmpName);
    $ext  = $info ? ($typeExts[$info[2]] ?? '') : '';
    if (!in_array($ext, $allowed, true)) {
        $answer(415, [], "«{$name}» - не картинка или неподходящий тип. Можно: " . implode(', ', $allowed));
    }
    $checked[] = [$tmpName, $ext];
}

$dir = rtrim($conf['upload_dir'], '/') . '/' . date('Y-m') . '/';
FileSys::makeDir(BASEPATH . $dir);

$urls = [];
foreach ($checked as [$tmpName, $ext]) {
    $fileName = bin2hex(random_bytes(16)) . ".{$ext}"; // Имя - случайное: исходное не используем (не угадать, не перезаписать)
    if (!move_uploaded_file($tmpName, BASEPATH . $dir . $fileName)) {
        $answer(500, $urls, 'Не удалось сохранить файл на сервере');
    }
    $urls[] = Root($dir . $fileName);
}

$answer(200, $urls);
