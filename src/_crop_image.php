<?php

use WideImage\WideImage;

Config('is_load_in_main_tpl', false);

$field              = preg_replace('/[^\w-]/', '', (string)Get('field')); // Идёт в CSS-селектор превью и id формы
$formId             = 'i-crop-form-' . ($field ?: 'image');
$defH               = intval(Get('def_h'));
$defW               = intval(Get('def_w'));
$hasDefHW           = $defH && $defW;
$aspectRatio        = $defH && $defW ? floatval($defW / $defH) : 1;
$uri                = Get('uri');
$url                = Root($uri . '&random=' . time());
$path               = realpath(BASEPATH . $uri);
$aPath              = pathinfo($path);
$hasThumbs          = Get('has_thumbs');
$sThumbs            = Get('thumbs');
$thumbs             = [];
$accessDirs         = [BASEPATH . 'upl/'];
$isImageInAccessDir = false;
$maxThumbs          = 10;   // Ограничения на превью из url-а, чтобы нельзя было заставить сервер делать огромные картинки
$maxThumbSize       = 3000;

if (strlen($sThumbs)) {
    foreach (explode('|', $sThumbs) as $w_and_h) {
        $t = array_map('intval', explode('x', $w_and_h));
        if (count($t) === 2 && $t[0] > 0 && $t[1] > 0 && $t[0] <= $maxThumbSize && $t[1] <= $maxThumbSize && count($thumbs) < $maxThumbs) {
            $thumbs[] = $t;
        }
    }
}

foreach ($accessDirs as $dir) {
    if ($path && str_starts_with($path, $dir) && @getimagesize($path) !== false) {
        $isImageInAccessDir = true;
        break;
    }
}

// Админ может обрезать любую картинку из upl/, а пользователь - только те, что сам загрузил (иначе можно испортить чужой аватар)
if ($isImageInAccessDir && !IS_ADMIN_AUTH) {
    $isImageInAccessDir = in_array($path, SessionManager::get('micron_my_uploads') ?: [], true);
}

if (!$isImageInAccessDir) {
    IncludeCom('403');
    ExitCom();
    return;
}

// Картинки на странице, которые после обрезки получат новый src (ImageCrop.js): превью каждого размера -
// .is-<field>-<w>x<h>-preview, сама картинка - .is-<field>-preview
$previews = [['selector' => ".is-{$field}-preview", 'url' => Root($uri)]];
foreach ($thumbs as $t) {
    $previews[] = [
        'selector' => ".is-{$field}-{$t[0]}x{$t[1]}-preview",
        'url'      => Root(ltrim(dirname($uri) . "/{$t[0]}x{$t[1]}/" . basename($uri), './')),
    ];
}

if (Post('is_set')) {
    // Координаты - в пикселях исходной картинки (их считает i/webpack/src/ImageCrop.js), не выходим за её края
    [$imgW, $imgH] = getimagesize($path);
    // Обрезка держит в памяти исходник, вырезанную копию и превью: поднимаем лимит до обработки
    Uploader::ensureImageMemory($path, 2.2);
    $x = min(max(intval(Post('x')), 0), $imgW - 1);
    $y = min(max(intval(Post('y')), 0), $imgH - 1);
    $w = min(intval(Post('w')), $imgW - $x);
    $h = min(intval(Post('h')), $imgH - $y);
    if ($w < 1 || $h < 1) {
        http_response_code(400);
        exit('0');
    }
    $image   = WideImage::load($path);
    $cropped = $image->crop($x, $y, $w, $h);
    $cropped->saveToFile($path);
    foreach ($thumbs as $t) {
        $oneThumbs = $aPath['dirname'] . "/" . $t[0] . 'x' . $t[1] . '/' . $aPath['basename'];
        Uploader::CreateThumbs($path, $oneThumbs, $t[0], $t[1]);
    }

    exit('1');
}