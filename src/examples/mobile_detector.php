<?php

$detect = new \Detection\MobileDetect();

// isMobile()/isTablet() бросают исключение, если User-Agent не задан или слишком длинный
try {
    $isMobile = $detect->isMobile();
    $isTablet = $detect->isTablet();
} catch (\Detection\Exception\MobileDetectException $e) {
    $isMobile = $isTablet = null;
}
