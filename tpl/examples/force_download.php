<div class="row">
    <div class="col-md-6 mb-3">
        <p>Вызов ф-ии ForceDownload должен быть до вывода любого контента. После вызова скрипт будет остановлен так как файл будет отдан в stdout</p>
        [code=Php]
        echo ForceDownload(BASEPATH . 'i/image/logo.png', 'micron_logo.png');
        [/code]
    </div>
    <div class="col-md-6 mb-3">
        <a href="<?= GetCurUrl('a=download') ?>" class="btn btn-primary">Загрузить лого</a>
    </div>
</div>