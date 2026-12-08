<?php

/**
 * Значение настройки окружения: сначала $_ENV (его заполняют .env и PHP-FPM), затем окружение процесса (getenv).
 * Второй источник нужен, когда переменная задана в контейнере/CLI, а в $_ENV не попала (variables_order без E)
 */
function Env($key, $default = null)
{
    if (array_key_exists($key, $_ENV)) {
        return $_ENV[$key];
    }

    $value = getenv($key);
    return $value === false ? $default : $value;
}
