<?php

// Ответ для окна с AJAX-контентом (кнопка «Открыть окно»): HTML без главного шаблона
if (Get('get_response')) {
    sleep(1); // Чтобы было видно индикатор загрузки
    Config('is_load_in_main_tpl', false);
    echo '<p>Содержимое загружено по AJAX: ' . date('d.m.Y H:i:s') . '</p>';
    echo str_repeat('<p class="text-secondary">Строка ответа сервера. Длинный ответ прокручивается внутри окна.</p>', 8);
    echo '<button type="button" class="btn btn-primary" data-bs-dismiss="modal">Понятно</button>';
    ExitCom();
    return;
}
