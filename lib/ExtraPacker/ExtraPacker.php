<?php

require_once dirname(__FILE__) . "/Lib/CssPacker.php";
require_once dirname(__FILE__) . "/Lib/HtmlPacker.php";
require_once dirname(__FILE__) . "/Lib/JSMin.php";

/**
 * ExtraPacker - для склеивания и сжатия css и js файлов, а так же сжатия html-контента
 *
 * Выбирает все js-ки (и отдельно css-ки) из <head> страницы, склеивает в 1 файл и пакует. Имя склейки - хеш набора
 * файлов и времени их изменения (js_<хеш>.js): тот же набор на разных страницах даёт тот же файл (кешируется браузером),
 * правка любого файла или другой набор - новый файл. В info-файл пишется состав последней склейки (раздел в админке).
 */
class ExtraPacker
{
    // Теги на странице куда нужно вставить спакованные файлы
    const TAG_CSS = '<!-- extraPackerCss -->';
    const TAG_JS = '<!-- extraPackerJs -->';

    // Только склеивать файлы
    const ONLY_MERGE_CSS = false;
    const ONLY_MERGE_JS = false;

    const ALWAYS_REPACK = false; // Перепаковывать при каждом вызове

    const COMPRESS_LEVEL = 9;

    // Склейка, которую не запрашивали столько секунд, удаляется при следующей сборке (используемые «продлеваются» раз в сутки)
    const BUNDLE_TTL = 7 * 86400;

    private bool $useGzip;
    private string $gzipExt = '.gz';

    private string $jsInfoFile;
    private string $jsCompressFile;
    private string $jsTransactionFile;

    private string $cssInfoFile;
    private string $cssCompressFile;
    private string $cssTransactionFile;

    private bool $packHtml;
    private bool $packCss;
    private bool $packJs;
    private bool $isActiveCss;
    private bool $isActiveJs;

    private $prepareJsFunc;
    private $prepareCssFunc;
    private $prepareEachFileFunc;

    private $pathToUrlForJsFunc;
    private $pathToUrlForCssFunc;
    private $urlToPathForJsFunc;
    private $urlToPathForCssFunc;

    private array $exceptionsJs;
    private array $exceptionsNotAddJs;
    private array $exceptionsCss;
    private array $exceptionsNotAddCss;

    private $preWriteCacheMiddleware;
    private $postWriteCacheMiddleware;

    private $statFilePath;
    private $repackedStat = [
        'css_pack_time' => 0,
        'css_repacked'  => false,
        'js_pack_time'  => 0,
        'js_repacked'   => false,
    ];

    private function prepareJsContent($jsContent)
    {
        return $this->prepareJsFunc ? call_user_func($this->prepareJsFunc, $jsContent) : $jsContent;
    }

    private function prepareCssContent($cssContent)
    {
        return $this->prepareCssFunc ? call_user_func($this->prepareCssFunc, $cssContent) : $cssContent;
    }

    // Время последней сборки (показывается в админке)
    private function updateTrans($type)
    {
        FileSys::writeFile($type == 'js' ? $this->jsTransactionFile : $this->cssTransactionFile, time());
    }

    /**
     * Имя файла склейки для набора файлов: js/js.js -> js/js_<хеш>.js.
     * В хеш входят адреса (в порядке подключения - для js он важен), время изменения и исключения из сжатия
     */
    private static function bundleFile(string $base, string $type, array $files, array $exceptions): string
    {
        $sign = implode('|', array_map(fn($f) => "{$f['addr']}:{$f['time']}", $files)) . '#' . implode('|', $exceptions);
        return preg_replace('~\.' . $type . '$~', '_' . substr(md5($sign), 0, 12) . ".{$type}", $base);
    }

    // Склейка используется - раз в сутки обновляем её время, чтобы уборка старых склеек её не тронула
    private function keepAlive(string $file): void
    {
        if (filemtime($file) < time() - 86400) {
            @touch($file);
            @touch($file . $this->gzipExt);
        }
    }

    // Удаляет склейки, которые давно не запрашивались (набор файлов сменился): без этого папка растёт с каждой правкой
    private function removeOldBundles(string $type, string $current): void
    {
        $border = time() - self::BUNDLE_TTL;
        $dir    = dirname($current);
        $files  = array_merge(
            glob("{$dir}/{$type}*.{$type}") ?: [],
            glob("{$dir}/{$type}*.{$type}{$this->gzipExt}") ?: []
        );
        foreach ($files as $file) {
            if ($file !== $current && $file !== $current . $this->gzipExt && @filemtime($file) < $border) {
                @unlink($file);
            }
        }
    }

    private function unique($files): array
    {
        $ret = [];
        array_walk(
            $files,
            function ($file) use (&$ret) {
                $ret[$file['addr']] = $file;
            }
        );
        return array_values($ret);
    }

    // Собирает склейку $type для набора $files, если её ещё нет, и возвращает путь к ней
    private function bundle(string $type, array $files, array $exceptions): string
    {
        $base = $type == 'js' ? $this->jsCompressFile : $this->cssCompressFile;
        $file = self::bundleFile($base, $type, $files, $exceptions);

        if (self::ALWAYS_REPACK || !is_file($file) || ($this->useGzip && !is_file($file . $this->gzipExt))) {
            $this->writeCompressFile($type, $file, $files, $exceptions);
            $this->removeOldBundles($type, $file);
        } else {
            $this->keepAlive($file);
        }

        return $file;
    }

    private function writeCompressFile($type, $compressFile, $files, $exceptions = [])
    {
        $this->repackedStat["{$type}_repacked"] = true;

        if ($this->preWriteCacheMiddleware) {
            call_user_func($this->preWriteCacheMiddleware);
        }

        $this->updateTrans($type);

        // Удаляем файлы из списка для запаковки которых уже нет на сервере
        foreach ($files as $k => $v) {
            if (!file_exists($v['addr'])) {
                unset($files[$k]);
            }
        }

        $packInfoAboutFiles = serialize($files);
        self::writeFileAtomic($type == 'js' ? $this->jsInfoFile : $this->cssInfoFile, $packInfoAboutFiles);

        foreach ($exceptions as $k => $v) {
            $exceptions[$k] = call_user_func($type == 'js' ? $this->urlToPathForJsFunc : $this->urlToPathForCssFunc, $v);
        }

        $endl             = $type == 'js' ? "\r\n;\r\n" : '';
        $exceptionContent = '';
        $content          = '';

        foreach ($files as $file) {
            $file       = $file['addr'];
            $curContent = file_get_contents($file);

            if ($this->prepareEachFileFunc) { // Если стоит обработка каждого файла перед добавлением в сжатый архив
                $curContent = call_user_func($this->prepareEachFileFunc, $curContent, $file, $type);
            }
            if (in_array($file, $exceptions)) {
                $exceptionContent .= $curContent . $endl;
            } else {
                $content .= $curContent . $endl;
            }
        }

        if ($type == 'js') {
            $packed = self::ONLY_MERGE_JS ? $content : JSMin::minify($content);
        } else {
            try {
                // math=always - как в less.php 4: деление считается и без скобок (в 5.x по умолчанию только в скобках)
                $parser = new \Less_Parser(['math' => 'always']);
                $parser->parse($content);
                $content = $parser->getCss();
            } catch (Exception $e) {
                trigger_error("Can not less compile: " . print_r($e), E_USER_ERROR);
            }

            $packed = self::ONLY_MERGE_CSS ? $content : (new CssPacker($content))->pack();
        }


        $packed = $type == 'js'
            ? $this->prepareJsContent($packed . $exceptionContent)
            : $this->prepareCssContent($exceptionContent . $packed);

        self::writeFileAtomic($compressFile, $packed);
        self::writeFileAtomic($compressFile . $this->gzipExt, (string)gzencode($packed, self::COMPRESS_LEVEL));

        if ($this->postWriteCacheMiddleware) {
            call_user_func($this->postWriteCacheMiddleware);
        }
    }

    /**
     * Атомарная запись файла сборки: пишем во временный файл рядом и переименовываем.
     * Иначе параллельный запрос может прочитать недописанный бандл или info-файл (FileSys::writeFile делает unlink + fopen)
     */
    private static function writeFileAtomic(string $file, string $content): void
    {
        $tmp = "{$file}." . getmypid() . '.tmp';
        if (@file_put_contents($tmp, $content, LOCK_EX) !== false && @rename($tmp, $file)) {
            return;
        }
        @unlink($tmp);
        FileSys::writeFile($file, $content); // Не получилось атомарно - пишем как раньше
    }

    // Время изменения less-файла с учётом всех его @import (рекурсивно): иначе правка в импортируемом файле
    // (например _main_menu.less внутри main.less) не меняет время главного файла и склейка не пересобирается
    private static function lessMtime(string $path, array &$visited = []): int
    {
        $real = realpath($path);
        if ($real === false || isset($visited[$real])) {
            return 0;
        }
        $visited[$real] = true;

        $time = (int)filemtime($real);
        preg_match_all('~@import\s*(?:\([^)]*\)\s*)?[\'"]([^\'"]+)[\'"]~', (string)file_get_contents($real), $m);
        foreach ($m[1] as $import) {
            if (preg_match('~^(https?:)?//~i', $import) || str_ends_with($import, '.css')) {
                continue;
            }
            $importPath = dirname($real) . '/' . $import;
            if (!pathinfo($import, PATHINFO_EXTENSION)) {
                $importPath .= '.less';
            }
            $time = max($time, self::lessMtime($importPath, $visited));
        }

        return $time;
    }

    private static function canUseGZIP(): bool
    {
        return str_contains($_SERVER['HTTP_ACCEPT_ENCODING'] ?? '', 'gzip') && extension_loaded('zlib');
    }

    private function htmlPack($html)
    {
        return Minify_HTML::minify($html);
    }

    private function jsPack($html)
    {
        $exceptions       = $this->exceptionsJs;
        $exceptionsNotAdd = $this->exceptionsNotAddJs;

        $s = preg_replace('/<!--.*-->/Uis', '', $html);
        $m = [];
        preg_match("~<head.*?>(.*?)</head>~is", $s, $m);
        if (empty($m)) {
            return $html;
        }

        $s = $m[1];
        $m = [];
        preg_match_all("~<script.*?src=['\"](.*?).js['\"].*?></script>~", $s, $m);
        if (empty($m)) {
            return $html;
        }

        $files    = [];
        $replaces = [];
        foreach ($m[1] as $k => $url) {
            $url = $url . ".js";
            if (in_array($url, $exceptionsNotAdd)) {
                unset($m[1][$k]);
                continue;
            }
            $replaces[$m[0][$k]] = '';

            $url     = call_user_func($this->urlToPathForJsFunc, $url);
            $files[] = ['time' => filemtime($url), 'addr' => $url];
        }
        $html = strtr($html, $replaces);

        $files = self::unique($files);

        if (!count($files)) {
            return str_ireplace(self::TAG_JS, '', $html);
        }

        if ($this->isActiveJs) {
            $bundle = $this->bundle('js', $files, $exceptions);
            $inc    = call_user_func(
                $this->pathToUrlForJsFunc,
                $this->useGzip ? $bundle . $this->gzipExt : $bundle
            );
            $html = str_ireplace(self::TAG_JS, self::TAG_JS . '<script type="text/javascript" charset="UTF-8" src="' . $inc . '"></script>', $html);
        } else {
            $inc = '';
            foreach ($files as $js) {
                $file = call_user_func($this->pathToUrlForJsFunc, $js['addr']);
                $inc  .= '<script type="text/javascript" charset="UTF-8" src="' . $file . '"></script>' . PHP_EOL;
            }

            $html = str_ireplace(self::TAG_JS, self::TAG_JS . $inc, $html);
        }

        return $html;
    }

    private function cssPack($html)
    {
        $exceptions       = $this->exceptionsCss;
        $exceptionsNotAdd = $this->exceptionsNotAddCss;

        $s = preg_replace('/<!--.*-->/Uis', '', $html);
        $m = [];
        preg_match("~<head[^e].*?>(.*?)</head>~is", $s, $m);
        if (empty($m)) {
            return $html;
        }

        $s = $m[1];
        $m = [];
        preg_match_all("~<link.*?href=['\"](.*?)\.(css|less)['\"].*?>~", $s, $m);
        if (empty($m)) {
            return $html;
        }

        $files    = [];
        $replaces = [];
        foreach ($m[1] as $k => $url) {
            $ext = $m[2][$k];
            $url .= ".$ext";
            if (in_array($url, $exceptionsNotAdd)) {
                unset($m[1][$k]);
                continue;
            }

            $replaces[$m[0][$k]] = '';
            $url                 = call_user_func($this->urlToPathForCssFunc, $url);
            if (!is_readable($url)) {
                trigger_error('Not found file for pack: ' . $url, E_USER_ERROR);
            }
            $files[] = ['time' => $ext === 'less' ? self::lessMtime($url) : filemtime($url), 'addr' => $url];
        }
        $html = strtr($html, $replaces);

        $files = self::unique($files);

        if (!count($files)) {
            return str_ireplace(self::TAG_CSS, '', $html);
        }

        if ($this->isActiveCss) {
            $bundle = $this->bundle('css', $files, $exceptions);
            $inc    = call_user_func(
                $this->pathToUrlForCssFunc,
                $this->useGzip ? $bundle . $this->gzipExt : $bundle
            );
            $html = str_ireplace(self::TAG_CSS, self::TAG_CSS . '<link rel="stylesheet" charset="UTF-8" type="text/css" href="' . $inc . '" />', $html);
        } else {
            $inc = '';
            foreach ($files as $css) {
                $file = call_user_func($this->pathToUrlForCssFunc, $css['addr']);
                $inc  .= '<link rel="stylesheet" charset="UTF-8" type="text/css" href="' . $file . '" />' . PHP_EOL;
            }

            $html = str_ireplace(self::TAG_CSS, self::TAG_CSS . $inc, $html);
        }

        return $html;
    }

    public function pack($html)
    {
        if (!str_contains($html, self::TAG_CSS) && !str_contains($html, self::TAG_JS)) {
            return $html;
        }

        ini_set('memory_limit', '1G');
        ini_set('max_execution_time', '99');

        $before = microtime(true);
        $html   = $this->packJs ? $this->jsPack($html) : $html;
        if ($this->repackedStat['js_repacked']) {
            $this->repackedStat['js_pack_time'] = microtime(true) - $before;
        }

        $before = microtime(true);
        $html   = $this->packCss ? $this->cssPack($html) : $html;
        if ($this->repackedStat['css_repacked']) {
            $this->repackedStat['css_pack_time'] = microtime(true) - $before;
        }

        $html = $this->packHtml ? $this->htmlPack($html) : $html;

        if ($this->statFilePath) {
            $stat = json_decode(FileSys::readFile($this->statFilePath), true);
            if ($this->repackedStat['js_pack_time']) {
                $stat['js_pack_time'] = $this->repackedStat['js_pack_time'];
            }
            if ($this->repackedStat['css_pack_time']) {
                $stat['css_pack_time'] = $this->repackedStat['css_pack_time'];
            }
            if ($stat) {
                FileSys::writeFile($this->statFilePath, json_encode($stat));
            }
        }

        return $html;
    }

    public function __construct(
        $urlToPathForJsFunc,
        $urlToPathForCssFunc,
        $pathToUrlForJsFunc,
        $pathToUrlForCssFunc,
        $preWriteCacheMiddleware,
        $postWriteCacheMiddleware,
        $jsInfoFile,
        $jsCompressFile,
        $jsTransactionFile,
        $cssInfoFile,
        $cssCompressFile,
        $cssTransactionFile,
        $packHtml,
        $packCss,
        $packJs,
        $isActiveCss,
        $isActiveJs,
        $exceptionsJs,
        $exceptionsNotAddJs,
        $exceptionsCss,
        $exceptionsNotAddCss,
        $useGzip,
        $prepareEachFileFunc,
        $prepareCssFunc,
        $prepareJsFunc,
        $statFilePath
    ) {
        $this->urlToPathForJsFunc       = $urlToPathForJsFunc;
        $this->urlToPathForCssFunc      = $urlToPathForCssFunc;
        $this->pathToUrlForJsFunc       = $pathToUrlForJsFunc;
        $this->pathToUrlForCssFunc      = $pathToUrlForCssFunc;
        $this->preWriteCacheMiddleware  = $preWriteCacheMiddleware;
        $this->postWriteCacheMiddleware = $postWriteCacheMiddleware;
        $this->jsInfoFile               = $jsInfoFile;
        $this->jsCompressFile           = $jsCompressFile;
        $this->jsTransactionFile        = $jsTransactionFile;
        $this->cssInfoFile              = $cssInfoFile;
        $this->cssCompressFile          = $cssCompressFile;
        $this->cssTransactionFile       = $cssTransactionFile;
        $this->packHtml                 = $packHtml;
        $this->packCss                  = $packCss;
        $this->packJs                   = $packJs;
        $this->isActiveCss              = $isActiveCss;
        $this->isActiveJs               = $isActiveJs;
        $this->exceptionsJs             = $exceptionsJs;
        $this->exceptionsNotAddJs       = $exceptionsNotAddJs;
        $this->exceptionsCss            = $exceptionsCss;
        $this->exceptionsNotAddCss      = $exceptionsNotAddCss;
        $this->useGzip                  = $useGzip && self::canUseGZIP();
        $this->prepareEachFileFunc      = $prepareEachFileFunc;
        $this->prepareCssFunc           = $prepareCssFunc;
        $this->prepareJsFunc            = $prepareJsFunc;
        $this->statFilePath             = $statFilePath;
    }
}
