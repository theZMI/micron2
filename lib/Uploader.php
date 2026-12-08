<?php

require_once BASEPATH . 'lib/CI_Upload.php';


class Uploader extends CI_Upload
{
    const FORM_LOAD = 'enctype="multipart/form-data" method="post"';

    protected $thumbPaths = [];

    public function getFinalConfig($config = [])
    {
        $finalConfig = Config(['uploader', 'default_config']);
        foreach ($config as $k => $v) {
            $finalConfig[$k] = $v;
        }
        return $finalConfig;
    }

    /**
     * Поднимает memory_limit под обработку одной картинки.
     * GD держит несжатое изображение в памяти (~5 байт на пиксель), а при resize/crop/повороте
     * копий бывает несколько; на базовом лимите 32M (core/config/php_ini.php) WideImage падает
     * с «Allowed memory size exhausted» даже на фото 2 Мпикс. Потолок - 512 МБ.
     * $factor - сколько копий картинки держим одновременно.
     */
    public static function ensureImageMemory(string $path, float $factor = 1.6): void
    {
        $info = @getimagesize($path);
        if (!$info) {
            return;
        }
        $need = min(536870912, (int)($info[0] * $info[1] * 5 * $factor) + 32 * 1024 * 1024);
        if (self::bytes(ini_get('memory_limit')) !== -1 && self::bytes(ini_get('memory_limit')) < $need) {
            ini_set('memory_limit', (string)$need);
        }
        set_time_limit(60);
    }

    /**
     * '32M' / '512M' / '-1' -> байты
     */
    public static function bytes(string $value): int
    {
        $value = trim($value);
        if ($value === '-1') {
            return -1;
        }
        $number = (int)$value;
        return match (strtolower(substr($value, -1))) {
            'g'     => $number * 1024 * 1024 * 1024,
            'm'     => $number * 1024 * 1024,
            'k'     => $number * 1024,
            default => $number,
        };
    }

    public static function createThumbs($source, $thumbs, $w, $h)
    {
        // Превью строится из исходника: без поднятого лимита памяти фото с телефона валит запрос
        self::ensureImageMemory($source, 1.6);

        $aThumbs = pathinfo($thumbs);
        FileSys::makeDir($aThumbs['dirname']);
        $image = \WideImage\WideImage::load($source);
        $image->resize($w, $h, 'outside') // Заполняем всю область w×h (с запасом), лишнее обрежет crop - так превью всегда ровно w×h
            ->crop('center', 'center', $w, $h)
            ->saveToFile($thumbs);
        return $thumbs;
    }

    public function upload($field, $config = [])
    {
        $finalConfig = $this->getFinalConfig($config);

        FileSys::makeDir($finalConfig['upload_path']);
        $this->initialize($finalConfig);

        $ret = $this->do_upload($field);

        if ($ret && is_array($finalConfig['thumbs'])) {
            $inf = $this->data();
            foreach ($finalConfig['thumbs'] as $v) {
                $newDir = $v['path'] ?? ($finalConfig['upload_path'] . $v['width'] . 'x' . $v['height'] . '/');
                $thumbs = $newDir . $inf['file_name'];

                self::createThumbs($inf['full_path'], $thumbs, $v['width'], $v['height']);

                /*
                FileSys::MakeDir($newDir);
                $image = WideImage::load($inf['full_path']);
                $image->resize($v['width'], $v['height'], 'outside')
                      ->crop('center', 'center', $v['width'], $v['height'])
                      ->saveToFile($newDir . $inf['file_name']);
                */

                $this->thumbPaths[] = $thumbs;//$newDir . $inf['file_name'];
            }
        }

        return $ret;
    }

    public function hasUpload($field)
    {
        return isset($_FILES[$field]) && isset($_FILES[$field]["tmp_name"]) && $_FILES[$field]["tmp_name"];
    }

    public function errors()
    {
        return $this->error_msg;
    }

    public function getInf($par = null)
    {
        $inf = $this->data();
        if (is_null($par)) {
            return $inf;
        }

        return isset($inf[$par]) ? $inf[$par] : null;
    }
}