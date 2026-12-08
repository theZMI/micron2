<?php

/**
 * Картинка файлом -> data:image/...;base64,... для вставки прямо в HTML (письмо, страница «Нет интернета»).
 * Отдаём только настоящие картинки из папки сайта и не больше $maxBytes: в data-URI попадает всё содержимое файла
 */
function GetBase64FromImage(string $path, int $maxBytes = 2097152): string
{
    if ($maxBytes <= 0 || !is_file($path) || !is_readable($path) || filesize($path) > $maxBytes) {
        return '';
    }
    $realPath = realpath($path);
    if ($realPath === false || !str_starts_with($realPath, BASEPATH)) {
        return '';
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($realPath);
    if (!in_array($mime, ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml', 'image/svg'], true)) {
        return '';
    }

    return "data:{$mime};base64," . base64_encode(FileSys::readFile($realPath));
}
