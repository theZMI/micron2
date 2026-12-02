<?php // Select с поиском: Tom Select (i/webpack/src/TomSelectInit.js), стили - i/scss/components/tom_select.scss ?>
<p>
    <a href="https://tom-select.js.org" target="_blank" rel="noopener">Tom Select</a> превращает обычный <code>&lt;select&gt;</code>
    или <code>&lt;input&gt;</code> в поле с поиском, множественным выбором и своими вариантами. Значение уходит с формой как
    у обычного поля. Включается атрибутом <code>data-tom-select</code> (настройки - JSON) или из JS: <code>new TomSelect(...)</code>.
</p>

<form class="row g-4 mb-4" style="max-width: 720px;" onsubmit="return false;">
    <div class="col-md-6">
        <label class="form-label" for="ts-city">Город (поиск, один вариант)</label>
        <select class="form-select" id="ts-city" name="city" data-tom-select='{"placeholder": "Выберите город"}'>
            <option value="">Выберите город</option>
            <?php foreach (['Москва', 'Санкт-Петербург', 'Новосибирск', 'Екатеринбург', 'Казань', 'Нижний Новгород', 'Самара', 'Омск'] as $city): ?>
                <option value="<?= $city ?>"><?= $city ?></option>
            <?php endforeach ?>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="ts-colors">Цвета (несколько вариантов)</label>
        <select class="form-select" id="ts-colors" name="colors[]" multiple data-tom-select='{"placeholder": "Выберите цвета"}'>
            <option value="red" selected>Красный</option>
            <option value="green">Зелёный</option>
            <option value="blue" selected>Синий</option>
            <option value="black">Чёрный</option>
            <option value="white">Белый</option>
        </select>
    </div>
    <div class="col-12">
        <label class="form-label" for="ts-tags">Метки (свои варианты, не больше двух)</label>
        <input type="text" class="form-control" id="ts-tags" name="tags" value="Test 2">
        <div class="form-text">Введите текст и нажмите Enter - появится свой вариант. Значение поля: <code id="ts-tags-value"></code></div>
    </div>
</form>
<script>
    (() => {
        const tags = new TomSelect('#ts-tags', {
            options: ['Test 1', 'Test 2', 'Test 3', 'Test 4', 'Test 5'].map(text => ({value: text, text})),
            create: true, // Разрешить свой вариант
            maxItems: 2, // Максимальное количество вариантов
            placeholder: 'Выбрать...',
        });
        const showValue = () => document.getElementById('ts-tags-value').textContent = document.getElementById('ts-tags').value;
        tags.on('change', showValue);
        showValue();
    })();
</script>

<h2 class="h5">Как подключить</h2>
<?= DocCode(<<<'CODE'
    <!-- Разметкой: включается сам при загрузке страницы (для HTML, вставленного позже, - TomSelect.initAll(контейнер)) -->
    <select class="form-select" name="city" data-tom-select='{"placeholder": "Выберите город"}'>
        <option value="">Выберите город</option>
        <option>Москва</option>
        <option>Казань</option>
    </select>

    <!-- Из JS: варианты списком, свои варианты, не больше двух. В поле уходит "Test 1,Test 2" -->
    <input type="text" class="form-control" id="tags" name="tags" value="Test 2">
    <script>
        const tags = new TomSelect('#tags', {
            options: [{value: 'Test 1', text: 'Test 1'}, {value: 'Test 2', text: 'Test 2'}],
            create: true,
            maxItems: 2,
        });
        tags.getValue();       // ['Test 2']
        tags.addItem('Test 1');
    </script>
    CODE, 'html') ?>
