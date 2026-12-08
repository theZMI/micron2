<?php

// PWA: подключается в <head> главного шаблона. manifest.json и service_worker.js кладутся в корень сайта:
// манифест подключает tpl/_common_head.php, service worker регистрируется здесь (только не на ENV=local)
$hasServiceWorker = is_readable(BASEPATH . 'service_worker.js');
