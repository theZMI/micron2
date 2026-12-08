// @ts-nocheck
"use strict";

// import "@webpack/test"; // Just example to include js/ts/less/css files
import "@scss/_all";
import * as bootstrap from "bootstrap";
import $ from "jquery";
import "jquery-form"; // Plugin ajaxForm, ajaxSubmit
import "@scss/_dev/_ajax_upload"; // Styles for _ajax_upload.php
import "@scss/_dev/_crop_image"; // Styles for _crop_image.php
import ViewPort from "@webpack/src/ViewPort"; // Минимальная ширина страницы на узких экранах (масштабирует вниз), значение - из SCSS
import CarouselHovering from "@webpack/src/CarouselHovering"; // Карусель, листающаяся при наведении: .carousel-with-hovering
import Lightbox from "@webpack/src/Lightbox"; // Модальное окно и галерея: ссылки с data-toggle="lightbox"
import ImageCrop from "@webpack/src/ImageCrop"; // Обрезка картинки в окне _crop_image (Cropper.js грузится по требованию)
import TomSelect from "@webpack/src/TomSelectInit"; // Select с поиском и множественным выбором
import "@webpack/src/MainMenuInit";
import "@webpack/src/shop";
import Notifications from "@webpack/src/Notifications";
import NotificationCenter from "@webpack/src/NotificationCenter";
import InfiniteScroll from "@webpack/src/InfiniteScroll";
import "@webpack/src/IMaskInit";
import "@webpack/src/CodeHighlightInit"; // Подсветка блоков кода (highlight.js грузится отдельно, только где есть код)
import "@webpack/src/HtmlEditorInit"; // Визуальный HTML-редактор _dev/html_editor (Jodit грузится отдельно, только где есть редактор)
import "@ts/helpers/pwdShower";
import { trClick } from "@ts/helpers/trClick";
import * as Vue from "vue"; // Сборка с компилятором шаблонов (alias vue$ в webpack.config.js)
import { UserModel } from "@ts/models/UserModel";
import { updateNetworkStatus } from "@ts/components/network_status";
import pinCodeForm from "@webpack/src/pinCodeForm";

// На экранах уже минимальной ширины (--site-viewport-min-width) страница уменьшается, а не ломает вёрстку
new ViewPort().init();

window.bootstrap = bootstrap;
window.Lightbox = Lightbox; // Lightbox.open({url, title}), Lightbox.close()
window.ImageCrop = ImageCrop;
window.TomSelect = TomSelect; // new TomSelect('#id', {...}), TomSelect.initAll(контейнер)
window.Notifications = Notifications; // Уведомления сайта: Notifications.success(...), .error(...), .show({...})
window.Vue = Vue; // Весь API Vue 3: Vue.createApp, Vue.ref, Vue.reactive, Vue.computed, Vue.watch, Vue.nextTick...
window.UserModel = UserModel;
window.trClick = trClick;
window.updateNetworkStatus = updateNetworkStatus; // Индикатор сети (компонент _dev/network_status), вызывается из _dev/pwa
window.pinCodeForm = pinCodeForm; // Vue-mixin для компонента _dev/pin_code_block

// Центр уведомлений: колокольчик в шапке (если пользователь вошёл)
document.addEventListener('DOMContentLoaded', () => {
    new NotificationCenter(); // Центр уведомлений
    InfiniteScroll.init(); // Бесконечная прокрутка каталога (если JS работает)
    CarouselHovering(); // Карусель, которая листается при наведении (.carousel-with-hovering)
});

$.webpackCompitedAt = parseInt(Date.now() / 1000);