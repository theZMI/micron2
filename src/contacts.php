<?php

// Страница «Связь»: карточки контактов. Шапку и сетку даёт главный шаблон
Config('page_header', [
    'title' => 'Написать автору',
    'lead'  => 'Micron делает один человек — без менеджеров и тикет-систем. Пишите напрямую: про движок, перенос на свой проект, ошибки в документации.',
]);

$manualCount = count(array_merge(...array_values(Config('manual_groups'))));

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
        'icon'   => 'bi-telephone',
        'title'  => 'Телефон',
        'value'  => SUPPORT_PHONE,
        'link'   => 'tel:' . PhoneFilter(SUPPORT_PHONE),
        'button' => 'Позвонить',
        'hint'   => 'Если удобнее обсудить голосом: понедельник–пятница, 10:00–19:00.',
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
    [
        'icon'   => 'bi-book',
        'title'  => 'Документация',
        'value'  => $manualCount . ' разделов мануала',
        'link'   => SiteRoot('manual'),
        'button' => 'Открыть документацию',
        'hint'   => 'Многие вопросы разобраны в мануале: от установки до приёма оплаты.',
    ],
];