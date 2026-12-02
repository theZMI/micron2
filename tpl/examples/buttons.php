<?php // Все кнопки и группы кнопок. Оформление — i/scss/bootstrap_overwrite.scss, демо-стили — i/scss/examples.scss ?>
<div class="ex-buttons">

    <section class="ex-buttons-section">
        <h2 class="ex-buttons-title">Сплошные варианты</h2>
        <p class="ex-buttons-note">Там, где Bootstrap заливает кнопку сплошным цветом, у нас стекло: полупрозрачный фон в тон варианта и тонкая рамка.</p>
        <div class="ex-buttons-row">
            <button type="button" class="btn btn-primary">Главная</button>
            <button type="button" class="btn btn-secondary">Второстепенная</button>
            <button type="button" class="btn btn-success">Успех</button>
            <button type="button" class="btn btn-danger">Опасность</button>
            <button type="button" class="btn btn-warning">Внимание</button>
            <button type="button" class="btn btn-info">Информация</button>
            <button type="button" class="btn btn-dark">Тёмная</button>
            <button type="button" class="btn btn-link">Ссылка</button>
        </div>
    </section>

    <section class="ex-buttons-section">
        <h2 class="ex-buttons-title">Контурные</h2>
        <p class="ex-buttons-note">Прозрачный фон и цветная рамка. При наведении кнопка заливается так же, как одноимённый сплошной вариант: <code>.btn-outline-success</code> становится <code>.btn-success</code> и так далее.</p>
        <div class="ex-buttons-row">
            <button type="button" class="btn btn-outline-primary">Главная</button>
            <button type="button" class="btn btn-outline-secondary">Второстепенная</button>
            <button type="button" class="btn btn-outline-success">Успех</button>
            <button type="button" class="btn btn-outline-danger">Опасность</button>
            <button type="button" class="btn btn-outline-warning">Внимание</button>
            <button type="button" class="btn btn-outline-info">Информация</button>
            <button type="button" class="btn btn-outline-dark">Тёмная</button>
        </div>
    </section>

    <section class="ex-buttons-section">
        <h2 class="ex-buttons-title">На тёмном фоне</h2>
        <p class="ex-buttons-note">Варианты <code>.btn-light</code> и <code>.btn-outline-light</code> в Bootstrap рассчитаны на тёмную подложку - на белой странице они почти сливаются. Показываем их там, где им место: на цветной панели или тёмном блоке.</p>
        <div class="ex-buttons-dark-panel">
            <button type="button" class="btn btn-light">Светлая</button>
            <button type="button" class="btn btn-outline-light">Светлая с рамкой</button>
            <button type="button" class="btn-close btn-close-white" aria-label="Закрыть"></button>
        </div>
    </section>

    <section class="ex-buttons-section">
        <h2 class="ex-buttons-title">Размеры</h2>
        <p class="ex-buttons-note">Крупная - главные действия, обычная - по умолчанию, мелкая - таблицы, фильтры и кнопки в строках.</p>
        <div class="ex-buttons-row">
            <button type="button" class="btn btn-primary btn-lg">Крупная</button>
            <button type="button" class="btn btn-primary">Обычная</button>
            <button type="button" class="btn btn-primary btn-sm">Мелкая</button>
        </div>
        <div class="ex-buttons-row">
            <button type="button" class="btn btn-outline-secondary btn-lg">Крупная</button>
            <button type="button" class="btn btn-outline-secondary">Обычная</button>
            <button type="button" class="btn btn-outline-secondary btn-sm">Мелкая</button>
        </div>
    </section>

    <section class="ex-buttons-section">
        <h2 class="ex-buttons-title">Иконки</h2>
        <p class="ex-buttons-note">Иконка перед текстом, после текста и кнопка только с иконкой (не забудьте <code>aria-label</code>).</p>
        <div class="ex-buttons-row">
            <button type="button" class="btn btn-primary"><i class="bi bi-download"></i> Скачать</button>
            <button type="button" class="btn btn-outline-secondary">Далее <i class="bi bi-chevron-right"></i></button>
            <button type="button" class="btn btn-light"><i class="bi bi-gear"></i></button>
            <button type="button" class="btn btn-outline-secondary" aria-label="В избранное"><i class="bi bi-heart"></i></button>
            <button type="button" class="btn btn-outline-secondary" aria-label="Сравнить"><i class="bi bi-bar-chart"></i></button>
            <button type="button" class="btn btn-primary"><i class="bi bi-check2"></i> Готово</button>
        </div>
        <div class="ex-buttons-row">
            <button type="button" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Добавить</button>
            <button type="button" class="btn btn-outline-secondary btn-sm" aria-label="Удалить"><i class="bi bi-trash3"></i></button>
            <button type="button" class="btn btn-primary btn-lg"><i class="bi bi-bag"></i> В корзину</button>
        </div>
    </section>

    <section class="ex-buttons-section">
        <h2 class="ex-buttons-title">Состояния</h2>
        <p class="ex-buttons-note">Активная и неактивная кнопки. У ссылки неактивность - класс <code>disabled</code> без поведения, у кнопки - атрибут <code>disabled</code>.</p>
        <div class="ex-buttons-row">
            <button type="button" class="btn btn-primary active" aria-pressed="true">Нажата</button>
            <button type="button" class="btn btn-outline-secondary active" aria-pressed="true">Нажата</button>
            <button type="button" class="btn btn-primary" disabled>Недоступна</button>
            <button type="button" class="btn btn-outline-secondary" disabled>Недоступна</button>
            <a href="#" class="btn btn-primary disabled" tabindex="-1" role="button" aria-disabled="true">Ссылка недоступна</a>
        </div>
    </section>

    <section class="ex-buttons-section">
        <h2 class="ex-buttons-title">Ширина</h2>
        <p class="ex-buttons-note">На всю ширину (<code>.w-100</code>) и одинаковой минимальной ширины, чтобы ряд не «плясал»: <code>.btn-min-width</code> и <code>.btn-min-width-lg</code>.</p>
        <div class="ex-buttons-row">
            <button type="button" class="btn btn-primary w-100">Кнопка на всю ширину</button>
        </div>
        <div class="ex-buttons-row">
            <button type="button" class="btn btn-primary btn-min-width">Оформить <i class="bi bi-chevron-right"></i></button>
            <button type="button" class="btn btn-outline-secondary btn-min-width">Отменить <i class="bi bi-chevron-right"></i></button>
        </div>
        <div class="ex-buttons-row">
            <button type="button" class="btn btn-primary btn-lg btn-min-width-lg">Перейти к оплате <i class="bi bi-chevron-right"></i></button>
        </div>
    </section>

    <section class="ex-buttons-section">
        <h2 class="ex-buttons-title">Группы кнопок</h2>
        <p class="ex-buttons-note">Группа склеивает кнопки в один блок: у крайних скругляются только внешние углы. Внутри - любые варианты.</p>
        <div class="ex-buttons-row">
            <div class="btn-group" role="group" aria-label="Основная группа">
                <button type="button" class="btn btn-primary">День</button>
                <button type="button" class="btn btn-primary">Неделя</button>
                <button type="button" class="btn btn-primary">Месяц</button>
            </div>
            <div class="btn-group" role="group" aria-label="Контурная группа">
                <button type="button" class="btn btn-outline-secondary">Список</button>
                <button type="button" class="btn btn-outline-secondary active" aria-pressed="true">Плитка</button>
                <button type="button" class="btn btn-outline-secondary">Таблица</button>
            </div>
            <div class="btn-group" role="group" aria-label="Смешанная группа">
                <button type="button" class="btn btn-primary">Сохранить</button>
                <button type="button" class="btn btn-outline-secondary">Отмена</button>
            </div>
        </div>
        <div class="ex-buttons-row">
            <div class="btn-group btn-group-sm" role="group" aria-label="Мелкая группа">
                <button type="button" class="btn btn-outline-secondary">1</button>
                <button type="button" class="btn btn-outline-secondary">2</button>
                <button type="button" class="btn btn-outline-secondary">3</button>
            </div>
            <div class="btn-group btn-group-lg" role="group" aria-label="Крупная группа">
                <button type="button" class="btn btn-primary">Назад</button>
                <button type="button" class="btn btn-primary">Вперёд</button>
            </div>
        </div>
    </section>

    <section class="ex-buttons-section">
        <h2 class="ex-buttons-title">Группа с выпадающим меню</h2>
        <p class="ex-buttons-note">Кнопка-действие и стрелка со списком: <code>dropdown-toggle-split</code> отделяет стрелку.</p>
        <div class="ex-buttons-row">
            <div class="btn-group">
                <button type="button" class="btn btn-primary">Сохранить</button>
                <button type="button" class="btn btn-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="visually-hidden">Ещё</span>
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#">Сохранить и закрыть</a></li>
                    <li><a class="dropdown-item" href="#">Сохранить копию</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="#">Удалить</a></li>
                </ul>
            </div>
            <div class="btn-group">
                <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">Действие</button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#">Экспорт в CSV</a></li>
                    <li><a class="dropdown-item" href="#">Экспорт в Excel</a></li>
                </ul>
            </div>
        </div>
    </section>

    <section class="ex-buttons-section">
        <h2 class="ex-buttons-title">Вертикальная группа</h2>
        <p class="ex-buttons-note">Для меню и панелей сбоку: <code>btn-group-vertical</code>.</p>
        <div class="ex-buttons-row">
            <div class="btn-group-vertical" role="group" aria-label="Вертикальная группа">
                <button type="button" class="btn btn-outline-secondary">Профиль</button>
                <button type="button" class="btn btn-outline-secondary active" aria-pressed="true">Заказы</button>
                <button type="button" class="btn btn-outline-secondary">Настройки</button>
            </div>
        </div>
    </section>

    <section class="ex-buttons-section">
        <h2 class="ex-buttons-title">Панель кнопок</h2>
        <p class="ex-buttons-note">Несколько групп в один ряд: <code>btn-toolbar</code> с внутренними <code>btn-group</code> и <code>input-group</code>.</p>
        <div class="btn-toolbar gap-2" role="toolbar" aria-label="Панель кнопок">
            <div class="btn-group me-2" role="group" aria-label="Форматирование">
                <button type="button" class="btn btn-outline-secondary" aria-label="Жирный"><i class="bi bi-type-bold"></i></button>
                <button type="button" class="btn btn-outline-secondary" aria-label="Курсив"><i class="bi bi-type-italic"></i></button>
                <button type="button" class="btn btn-outline-secondary" aria-label="Подчёркнутый"><i class="bi bi-type-underline"></i></button>
            </div>
            <div class="btn-group me-2" role="group" aria-label="Выравнивание">
                <button type="button" class="btn btn-outline-secondary" aria-label="По левому краю"><i class="bi bi-text-left"></i></button>
                <button type="button" class="btn btn-outline-secondary" aria-label="По центру"><i class="bi bi-text-center"></i></button>
                <button type="button" class="btn btn-outline-secondary" aria-label="По правому краю"><i class="bi bi-text-right"></i></button>
            </div>
            <div class="input-group" style="max-width: 240px;">
                <input type="text" class="form-control" placeholder="Ссылка" aria-label="Ссылка">
                <button type="button" class="btn btn-outline-secondary">Вставить</button>
            </div>
        </div>
    </section>

    <section class="ex-buttons-section">
        <h2 class="ex-buttons-title">Кнопка «закрыть»</h2>
        <p class="ex-buttons-note">Крестик для модальных окон, алертов и плашек. <code>btn-close-white</code> для тёмного фона показан выше, в секции «На тёмном фоне».</p>
        <div class="ex-buttons-row">
            <button type="button" class="btn-close" aria-label="Закрыть"></button>
            <button type="button" class="btn-close" disabled aria-label="Закрыть"></button>
        </div>
    </section>

    <section class="ex-buttons-section">
        <h2 class="ex-buttons-title">Загрузка</h2>
        <p class="ex-buttons-note">Пока идёт запрос, кнопка блокируется и показывает спиннер - состояние делает скрипт страницы.</p>
        <div class="ex-buttons-row">
            <button type="button" class="btn btn-primary" disabled>
                <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
                <span role="status">Отправляем…</span>
            </button>
            <button type="button" class="btn btn-outline-secondary" disabled>
                <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
                <span role="status">Загружаем…</span>
            </button>
        </div>
    </section>

</div>