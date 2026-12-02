<?php // Внутренний шаблон кабинета: только обёртка под контент.
// Навигация по разделам — в меню кабинета (offcanvas в шапке), дублировать её на странице не нужно ?>
<div class="user-cabinet-wrapper d-flex flex-column flex-grow-1">
    <?= $content ?>
</div>
