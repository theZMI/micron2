<?php

// Страница «Связь»: карточки контактов. Шапку и сетку даёт главный шаблон
Config('page_header', [
    'title' => 'Написать автору',
]);

$contacts = [
    [
        'icon'   => 'bi-envelope',
        'title'  => 'Почта',
        'value'  => SUPPORT_EMAIL,
        'link'   => 'mailto:' . SUPPORT_EMAIL,
        'button' => 'Написать письмо',
        'hint'   => 'Лучший способ для вопросов по движку: отвечаю в течение рабочего дня.',
        'accent' => true,
    ],
    [
        'icon'     => 'bi-github',
        'title'    => 'GitHub',
        'value'    => 'github.com/theZMI/micron2',
        'link'     => 'https://github.com/theZMI/micron2',
        'button'   => 'Открыть репозиторий',
        'hint'     => 'Ошибки и предложения — в issues, готовые правки — pull request.',
        'external' => true,
    ],
];