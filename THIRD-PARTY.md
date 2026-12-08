# Сторонние компоненты

Код самого движка распространяется по лицензии MIT (см. `LICENSE`). Вместе с ним
поставляются сторонние компоненты — у каждого своя лицензия.

## Фронтенд

| Компонент | Где лежит | Лицензия |
|---|---|---|
| Bootstrap 5 | `i/webpack/node_modules/bootstrap` (собирается в `i/webpack/dist`) | MIT |
| Bootstrap Icons | `i/webpack/node_modules/bootstrap-icons` | MIT |
| jQuery | `i/webpack/node_modules/jquery` | MIT |
| jQuery UI, jQuery Form, IMask, Vue 3 | `i/webpack/node_modules`, `i/ts`, `i/js` | MIT (у каждой — своя) |
| Cropper.js 2 (обрезка картинок) | `i/webpack/node_modules/cropperjs`, `@cropper/*` (собирается в `i/webpack/dist` отдельным файлом) | MIT |
| Tom Select (select с поиском) | `i/webpack/node_modules/tom-select`, `@orchidjs/*` | Apache-2.0 — текст в `i/webpack/node_modules/tom-select/LICENSE`; при распространении сборки сохраните его |
| PT Sans | `i/fonts/ptsans` | SIL Open Font License 1.1 — текст в `i/fonts/ptsans/OFL.txt` |
| Elemental End (шрифт логотипа) | `i/fonts/elemental_end` | CC BY-NC-ND 3.0 — **только некоммерческое использование**, без изменений и производных. Текст в `i/fonts/elemental_end/license.txt`; для коммерческого сайта шрифт нужно заменить |
| Jodit (визуальный HTML-редактор) | `i/webpack/node_modules/jodit` (собирается в `i/webpack/dist` отдельным файлом) | MIT |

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