<div class="row">
    <div class="col-12">
        [code=Php]
        // Создать qr-код и положить по указанному пути:
        CreateQrCode('Hello world', BASEPATH . 'tmp/qrcodes/hello_world.png');

        // Создать QR-код в 300х300 пикселях, с отступами в 30px и подписью '№ 0123456789 Test'
        CreateQrCode('Hello world', BASEPATH . 'tmp/qrcodes/hello_world_with_label.png', 300, 30, '№ 0123456789 Test');
        [/code]
    </div>
</div>
<?php
CreateQrCode('Hello world', BASEPATH . 'tmp/qrcodes/hello_world.png');
CreateQrCode('Hello world', BASEPATH . 'tmp/qrcodes/hello_world_with_label.png', 300, 30, '№ 0123456789 Test');
?>
<div class="row g-3">
    <div class="col-sm-6">
        <img src="<?= Root('tmp/qrcodes/hello_world.png') ?>" alt="QR-код «Hello world»" class="img-fluid border rounded">
    </div>
    <div class="col-sm-6">
        <img src="<?= Root('tmp/qrcodes/hello_world_with_label.png') ?>" alt="QR-код с подписью" class="img-fluid border rounded">
    </div>
</div>