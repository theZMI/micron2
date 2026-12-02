// Визуальный HTML-редактор Jodit (MIT, https://xdsoft.net/jodit/) для компонента _dev/html_editor.
// Собирается отдельно от app.js (dist/html_editor.js и файл с самим Jodit): его подгружает HtmlEditorInit.js только там, где есть редактор.
// ESM-сборка Jodit сама подключает лишь базовые плагины, остальные - ниже. Не подключены: file (загрузка любых файлов -
// сервер принимает только картинки), print, limit, ai-assistant, speech-recognize
import { Jodit } from 'jodit';
import 'jodit/esm/plugins/add-new-line/add-new-line.js';
import 'jodit/esm/plugins/anchor/anchor.js';
import 'jodit/esm/plugins/class-span/class-span.js';
import 'jodit/esm/plugins/clean-html/clean-html.js';
import 'jodit/esm/plugins/clipboard/clipboard.js';
import 'jodit/esm/plugins/copy-format/copy-format.js';
import 'jodit/esm/plugins/drag-and-drop/drag-and-drop.js';
import 'jodit/esm/plugins/drag-and-drop-element/drag-and-drop-element.js';
import 'jodit/esm/plugins/focus/focus.js';
import 'jodit/esm/plugins/fullsize/fullsize.js';
import 'jodit/esm/plugins/hr/hr.js';
import 'jodit/esm/plugins/image-processor/image-processor.js';
import 'jodit/esm/plugins/image-properties/image-properties.js';
import 'jodit/esm/plugins/indent/indent.js';
import 'jodit/esm/plugins/justify/justify.js';
import 'jodit/esm/plugins/key-arrow-outside/key-arrow-outside.js';
import 'jodit/esm/plugins/media/media.js';
import 'jodit/esm/plugins/mobile/mobile.js';
import 'jodit/esm/plugins/paste/paste.js';
import 'jodit/esm/plugins/paste-from-word/paste-from-word.js';
import 'jodit/esm/plugins/paste-storage/paste-storage.js';
import 'jodit/esm/plugins/preview/preview.js';
import 'jodit/esm/plugins/resize-cells/resize-cells.js';
import 'jodit/esm/plugins/resize-handler/resize-handler.js';
import 'jodit/esm/plugins/resizer/resizer.js';
import 'jodit/esm/plugins/search/search.js';
import 'jodit/esm/plugins/select/select.js';
import 'jodit/esm/plugins/select-cells/select-cells.js';
import 'jodit/esm/plugins/source/source.js';
import 'jodit/esm/plugins/spellcheck/spellcheck.js';
import 'jodit/esm/plugins/sticky/sticky.js';
import 'jodit/esm/plugins/symbols/symbols.js';
import 'jodit/esm/plugins/tab/tab.js';
import 'jodit/esm/plugins/table-keyboard-navigation/table-keyboard-navigation.js';
import 'jodit/esm/plugins/video/video.js';
import 'jodit/esm/plugins/video-properties/video-properties.js';
import 'jodit/esm/plugins/xpath/xpath.js';
import 'jodit/es2021/jodit.min.css';

const isDarkTheme = () => document.documentElement.getAttribute('data-bs-theme') === 'dark';

/**
 * Превращает textarea в редактор. Настройки - из атрибута data-html-editor: {height, uploadUrl}
 * @param {HTMLTextAreaElement} area
 * @returns {Jodit}
 */
export function makeHtmlEditor(area) {
    let opts = {};
    try {
        opts = JSON.parse(area.getAttribute('data-html-editor') || '{}');
    } catch (e) {
        console.error('html_editor: неверный data-html-editor', e);
    }
    const canUpload = Boolean(opts.uploadUrl);

    const editor = Jodit.make(area, {
        // Язык - из <html lang="..."> (ru, en...)
        language: 'auto',
        theme: isDarkTheme() ? 'dark' : 'default',
        // Высота растёт вместе с текстом, height из компонента - минимальная
        height: 'auto',
        minHeight: opts.height || 300,
        toolbarAdaptive: false, // Все кнопки видны сразу, а не прячутся в «...» на средних экранах
        hidePoweredByJodit: true,
        removeButtons: ['about', 'file'],
        // wrapNodes оборачивает текст и строчные теги верхнего уровня в <p>: короткий текст «Тел.: <a href="tel:...">»
        // из подвала или заголовка превратился бы в абзац с отступами
        disablePlugins: ['wrapNodes'],

        // Режим исходника - обычный textarea: Ace и js-beautify Jodit грузит с CDN, а HTML страниц переформатировать не нужно
        sourceEditor: 'area',
        beautifyHTML: false,

        // Картинки - без фиксированной ширины, класс img-fluid (не шире блока) добавляется при вставке
        imageDefaultWidth: null,

        // Правится HTML страниц сайта: вёрстку Bootstrap не трогаем.
        // Защита от XSS при вставке чужого HTML остаётся: <script>, обработчики on* и ссылки javascript: вырезаются
        cleanHTML: {
            replaceOldTags: false,        // <i class="bi ..."> - иконки, не превращать в <em>
            removeEmptyElements: false,   // Пустые <i class="bi">, <div class="..."> - часть вёрстки
            replaceNBSP: false,           // Неразрывные пробелы - часть типографики
            fillEmptyParagraph: false,
            denyTags: 'script,object,embed', // iframe (видео, карты) - можно
            sandboxIframesInContent: false,  // Иначе sandbox="" попадёт в страницу и сломает видео/карты
        },

        // Загрузка картинок (кнопка «Изображение», вставка из буфера, перетаскивание) - только если разрешена компонентом
        enableDragAndDropFileToEditor: canUpload,
        uploader: canUpload
            ? {
                url: opts.uploadUrl,
                insertImageAsBase64URI: false,
                imagesExtensions: ['jpg', 'jpeg', 'png', 'gif', 'webp'],
            }
            : {
                url: '',
                insertImageAsBase64URI: false,
            },
    });

    editor.e.on('afterInsertImage', image => {
        if (image && image.nodeName === 'IMG') {
            image.classList.add('img-fluid');
            editor.synchronizeValues(); // Правка класса - не событие редактора: сами переносим HTML в textarea
        }
    });

    return editor;
}
