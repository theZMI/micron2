# Сторонние компоненты

Код самого движка распространяется по лицензии MIT (см. `LICENSE`). Вместе с ним
поставляются сторонние компоненты — у каждого своя лицензия.

## Фронтенд

| Компонент | Где лежит | Лицензия |
|---|---|---|
| Bootstrap 5 | `i/webpack/node_modules/bootstrap` (собирается в `i/webpack/dist`) | MIT |
| Bootstrap Icons | `i/webpack/node_modules/bootstrap-icons` | MIT |
| jQuery | `i/webpack/node_modules/jquery` | MIT |
| jQuery UI, jQuery Form, MagicSuggest, IMask, Vue 3 | `i/webpack/node_modules`, `i/ts`, `i/js` | MIT (у каждой — своя) |
| PT Sans | `i/fonts/ptsans` | SIL Open Font License 1.1 — текст в `i/fonts/ptsans/OFL.txt` |
| CKEditor 4 | `lib/CKEditor` | GPL, LGPL или MPL — текст в `lib/CKEditor/LICENSE.html` |

## PHP-библиотеки

Ставятся composer-ом в `vendor/` (в git не попадают). Их лицензии лежат рядом
с пакетами: `vendor/<пакет>/LICENSE*`; полный список — `vendor/composer/installed.json`.
Основные: DbSimple и модели, pecee/simple-router, PHPMailer, PhpSpreadsheet,
endroid/qr-code, клиенты ЮKassa и Сбера — MIT, LGPL-2.1 и Apache-2.0 в разных сочетаниях.

## Что это значит на практике

- Можно брать код движка в свои проекты, в том числе коммерческие, и не указывать
  автора в интерфейсе — достаточно сохранить `LICENSE` в копии кода.
- Для шрифта PT Sans при распространении сборки нужен текст OFL — он уже лежит рядом
  со шрифтами.
- CKEditor остаётся под своей лицензией: при публикации сайта оставьте
  `lib/CKEditor/LICENSE.html`.
