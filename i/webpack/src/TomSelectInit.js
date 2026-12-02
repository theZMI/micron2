// Select с поиском, множественным выбором и своими вариантами - Tom Select (замена magicsuggest).
// Документация пакета: https://tom-select.js.org (все настройки и плагины работают как там).
//
// Из JS:      new TomSelect('#tags', {create: true, maxItems: 2})
// Разметкой:  <select class="form-select" data-tom-select='{"create": true}'>…</select> - включается сам при загрузке страницы;
//             для разметки, вставленной позже (AJAX), - TomSelect.initAll(контейнер)
// Отличия от пакета: русские подписи и для поля с несколькими вариантами по умолчанию плагин remove_button (крестик у варианта).
import TomSelectBase from "tom-select"; // Полная сборка со всеми плагинами (remove_button, clear_button, checkbox_options…)

const RENDER_RU = {
    no_results: () => '<div class="no-results">Ничего не найдено</div>',
    option_create: (data, escape) => `<div class="create">Добавить <strong>${escape(data.input)}</strong>…</div>`,
    loading: () => '<div class="spinner"></div>',
};

function isSingle(el, settings) {
    if (settings.maxItems === 1) {
        return true;
    }
    return el instanceof HTMLSelectElement && !el.multiple && settings.maxItems === undefined;
}

class TomSelect extends TomSelectBase {
    constructor(input, settings = {}) {
        const el = typeof input === 'string' ? document.querySelector(input) : input;
        const opts = {...settings, render: {...RENDER_RU, ...(settings.render || {})}};
        if (opts.plugins === undefined && el && !isSingle(el, settings)) {
            opts.plugins = ['remove_button'];
        }
        super(el || input, opts);
    }

    /**
     * Включить Tom Select у всех [data-tom-select] внутри root (настройки - JSON в значении атрибута)
     */
    static initAll(root = document) {
        root.querySelectorAll('[data-tom-select]').forEach(el => {
            if (el.tomselect) {
                return;
            }
            let settings = {};
            try {
                settings = JSON.parse(el.dataset.tomSelect || '{}');
            } catch (e) {
                console.error('data-tom-select: настройки должны быть в JSON', el, e);
            }
            new TomSelect(el, settings);
        });
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => TomSelect.initAll());
} else {
    TomSelect.initAll();
}

export default TomSelect;
