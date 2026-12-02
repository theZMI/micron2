// Визуальный HTML-редактор (компонент _dev/html_editor): <textarea data-html-editor='{"height":300,"uploadUrl":"..."}'>.
// Сам редактор (Jodit, ./HtmlEditor.js) собирается отдельно от app.js и грузится только там, где он есть

function initHtmlEditors(root = document) {
    const areas = root.querySelectorAll('textarea[data-html-editor]:not([data-html-editor-ready])');
    if (!areas.length) {
        return Promise.resolve([]);
    }
    areas.forEach(area => area.setAttribute('data-html-editor-ready', '1'));
    return import(/* webpackChunkName: "html_editor" */ './HtmlEditor').then(({ makeHtmlEditor }) =>
        Array.from(areas, area => makeHtmlEditor(area))
    );
}

// Для полей, добавленных на страницу позже (AJAX, модальные окна): window.initHtmlEditors(контейнер)
window.initHtmlEditors = initHtmlEditors;

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => initHtmlEditors());
} else {
    initHtmlEditors();
}
