<?php

// Страница «Нет интернета»: её кеширует service_worker.js и показывает, если сеть недоступна (tpl/_dev/pwa.php)
Config('is_load_in_main_tpl', false);
BrowserDataCache::offCachePage();

// Картинку вставляем в страницу как data-URI: внешние файлы офлайн не загрузятся
$imageNoInternet = GetBase64FromImage(BASEPATH . 'i/image/pwa/no_internet.png');
