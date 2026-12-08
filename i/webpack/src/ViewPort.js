import { apply } from 'viewport-extra';

/**
 * Минимальная ширина страницы на телефонах: уже неё браузер масштабирует страницу целиком, а не ломает вёрстку.
 * Значение берём из SCSS-переменной (--site-viewport-min-width, i/scss/_variables.scss и components/common.scss),
 * чтобы не держать одно и то же число в двух местах
 */
export default class {
    init() {
        const cssValue = getComputedStyle(document.documentElement).getPropertyValue('--site-viewport-min-width').trim();
        const minWidth = parseInt(cssValue, 10) || 400; // 400 - если стили ещё не загрузились или переменной нет
        apply([{content: {minimumWidth: minWidth}}]);
    }
}
