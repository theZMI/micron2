<?php // Ключи - в .env (YANDEX_MAPS_API_KEY, YANDEX_SUGGEST_API_KEY), в коде их не держим ?>
<?php if (Env('YANDEX_MAPS_API_KEY')): ?>
    <script src="https://api-maps.yandex.ru/2.1/?<?= http_build_query([
        'apikey'         => Env('YANDEX_MAPS_API_KEY'),
        'suggest_apikey' => Env('YANDEX_SUGGEST_API_KEY'),
        'lang'           => 'ru_RU',
        'load'           => 'package.full',
    ], '', '&amp;') ?>"></script>
    <script src="<?= Root('i/js/_dev/yandex-address-input.js') ?>"></script>
    <script>
        $(function () {
            initMap(ymaps); // Можно задать центр: initMap(ymaps, 51.507351, -0.127696)
        });
    </script>

    <div class="mb-3">
        <label for="id-suggest" class="form-label">Адрес</label>
        <input type="text" name="address" class="form-control mb-3" id="id-suggest" value=""/>
        <div id="id-map" class="location-block-map rounded-4 overflow-hidden" style="height: 350px;"></div>
    </div>
    <div class="mb-3">
        <label class="form-label">Координаты</label>
        <div class="row g-2">
            <div class="col">
                <input type="text" class="form-control xdata-address-latitude" aria-label="Широта"/>
            </div>
            <div class="col">
                <input type="text" class="form-control xdata-address-longitude" aria-label="Долгота"/>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-warning">
        Для примера нужны ключи Яндекс.Карт: укажите <code>YANDEX_MAPS_API_KEY</code> и <code>YANDEX_SUGGEST_API_KEY</code> в <code>.env</code>.
    </div>
<?php endif ?>
