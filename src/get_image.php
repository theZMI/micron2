<?php

/**
 * Картинка нужного размера: /get_image?uri=upl/shop/products/1/photo.jpg&w=400[&h=300]
 *
 * h можно не указывать (или h=auto): высота посчитается по пропорции, картинка не обрежется.
 * Если указаны и w, и h - картинка «заполняет» этот прямоугольник и обрезается по центру.
 * Превью кешируется в upl/thumbs/<w>x<h>/<uri> и дальше отдаётся Apache напрямую (см. .htaccess).
 * Настройки - core/config/image_resize.php
 */

Config('is_load_in_main_tpl', false);

$fail = function (): void {
    header(Php::status(404));
    die('Not found');
};

$config = Config('image_resize');
if (empty($config['is_enabled'])) {
    $fail();
}

$basePath = realpath(BASEPATH);
if ($basePath === false) {
    $fail();
}

// Путь к картинке: только внутри разрешённых папок, без выхода назад и служебных символов
$uri = ltrim(str_replace('\\', '/', (string)Get('uri')), '/');
if ($uri === '' || preg_match('~\.\.|[\x00-\x1f]~', $uri)) {
    $fail();
}
$thumbsDir = trim((string)$config['thumbs_dir'], '/') . '/';
if (str_starts_with($uri, $thumbsDir)) {
    $fail();
}
$isAllowed = false;
foreach ((array)$config['dirs'] as $dir) {
    $dir = trim((string)$dir, '/') . '/';
    if ($dir !== '/' && str_starts_with($uri, $dir)) {
        $isAllowed = true;
        break;
    }
}
if (!$isAllowed) {
    $fail();
}

$extension = strtolower(pathinfo($uri, PATHINFO_EXTENSION));
if (!in_array($extension, (array)$config['extensions'], true)) {
    $fail();
}

$sourcePath = BASEPATH . $uri;
$sourceReal = realpath($sourcePath);
if ($sourceReal === false || !str_starts_with($sourceReal, $basePath . DIRECTORY_SEPARATOR) || !is_file($sourceReal)) {
    $fail();
}

$sourceSize = (int)@filesize($sourceReal);
$info       = @getimagesize($sourceReal);
$imageTypes = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF, IMAGETYPE_WEBP];
if (!$info || $sourceSize <= 0 || $sourceSize > (int)$config['max_source_bytes'] || !in_array($info[2], $imageTypes, true)) {
    $fail();
}
[$sourceWidth, $sourceHeight] = $info;
if ($sourceWidth * $sourceHeight > (int)$config['max_pixels']) {
    $fail();
}

// Размер: шире/выше исходника не делаем
$width       = min((int)Get('w', 0), (int)$config['max_width'], $sourceWidth);
$heightParam = (string)Get('h', 'auto');
$height      = $heightParam !== 'auto' && (int)$heightParam > 0
    ? min((int)$heightParam, (int)$config['max_height'], $sourceHeight)
    : 0;
if ($width <= 0) {
    $fail();
}
if ($height <= 0) {
    $height = max(1, (int)round($sourceHeight * $width / $sourceWidth));
}

// Меньше исходника - значит уже отдаём сам файл (не гоняем GD зря)
if ($width >= $sourceWidth && $height >= $sourceHeight) {
    BrowserDataCache::outFile($sourceReal);
    exit;
}

$thumbPath = BASEPATH . $thumbsDir . "{$width}x{$height}/{$uri}";
$thumbReal = realpath(dirname($thumbPath));
if ($thumbReal !== false && !str_starts_with($thumbReal, $basePath . DIRECTORY_SEPARATOR)) {
    $fail();
}
if (is_file($thumbPath)) {
    BrowserDataCache::outFile($thumbPath);
    exit;
}

// Перебором размеров одной картинки можно забить диск: считаем уже сделанные варианты и новые не плодим
$maxVariants = (int)($config['variants_per_file'] ?? 0);
if ($maxVariants > 0 && is_dir(BASEPATH . $thumbsDir)) {
    $variants = 0;
    foreach (scandir(BASEPATH . $thumbsDir) ?: [] as $sizeDir) {
        if ($sizeDir === '.' || $sizeDir === '..') {
            continue;
        }
        if (is_file(BASEPATH . $thumbsDir . $sizeDir . '/' . $uri)) {
            $variants++;
            if ($variants >= $maxVariants) {
                $fail();
            }
        }
    }
}

// GD держит несжатую картинку в памяти (~5 байт на пиксель) - поднимаем лимит на время обработки
Uploader::ensureImageMemory($sourceReal, 1.6);

$source = match ($info[2]) {
    IMAGETYPE_JPEG => imagecreatefromjpeg($sourceReal),
    IMAGETYPE_PNG  => imagecreatefrompng($sourceReal),
    IMAGETYPE_GIF  => imagecreatefromgif($sourceReal),
    IMAGETYPE_WEBP => imagecreatefromwebp($sourceReal),
    default        => false,
};
if (!$source) {
    $fail();
}

// Обрезаем по центру так, чтобы картинка заполнила w×h целиком
$dstRatio = $width / $height;
$srcRatio = $sourceWidth / $sourceHeight;
if ($srcRatio > $dstRatio) {
    $cropHeight = $sourceHeight;
    $cropWidth  = max(1, (int)round($sourceHeight * $dstRatio));
    $cropX      = (int)(($sourceWidth - $cropWidth) / 2);
    $cropY      = 0;
} else {
    $cropWidth  = $sourceWidth;
    $cropHeight = max(1, (int)round($sourceWidth / $dstRatio));
    $cropX      = 0;
    $cropY      = (int)(($sourceHeight - $cropHeight) / 2);
}

$target = imagecreatetruecolor($width, $height);
if ($info[2] !== IMAGETYPE_JPEG) { // Прозрачность PNG/GIF/WebP сохраняем
    imagealphablending($target, false);
    imagesavealpha($target, true);
    imagefill($target, 0, 0, imagecolorallocatealpha($target, 0, 0, 0, 127));
}
imagecopyresampled($target, $source, 0, 0, $cropX, $cropY, $width, $height, $cropWidth, $cropHeight);
imagedestroy($source);

FileSys::makeDir(dirname($thumbPath));
$quality = (int)$config['quality'];
$isSaved = match ($info[2]) {
    IMAGETYPE_JPEG => imagejpeg($target, $thumbPath, $quality),
    IMAGETYPE_PNG  => imagepng($target, $thumbPath, 9),
    IMAGETYPE_GIF  => imagegif($target, $thumbPath),
    IMAGETYPE_WEBP => imagewebp($target, $thumbPath, $quality),
};
imagedestroy($target);

if (!$isSaved || !is_file($thumbPath)) {
    $fail();
}

BrowserDataCache::outFile($thumbPath);
exit;
