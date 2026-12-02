<?php // Модальное окно и галерея: i/webpack/src/Lightbox.js (Bootstrap 5 Modal + Carousel), стили - i/scss/components/lightbox.scss ?>
<p>
    Любая ссылка с <code>data-toggle="lightbox"</code> открывается в модальном окне Bootstrap 5: картинка - как картинка,
    ролик YouTube - во встроенном плеере, остальное грузится по AJAX (скрипты из ответа выполняются).
    Ссылки с одинаковым <code>data-gallery</code> листаются стрелками, клавишами ←/→ и свайпом.
</p>

<h2 class="h5 mt-4">Окно с контентом по AJAX</h2>
<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="<?= GetCurUrl('get_response=1') ?>" data-toggle="lightbox" data-title="Окно с контентом по AJAX" class="btn btn-primary">
        Открыть окно
    </a>
    <button type="button" class="btn btn-outline-secondary" id="lightbox-js-open">Открыть из JS</button>
    <a href="https://www.youtube.com/watch?v=aqz-KE-bpKQ" data-toggle="lightbox" data-title="Видео с YouTube" class="btn btn-outline-secondary">
        Видео с YouTube
    </a>
</div>
<script>
    document.getElementById('lightbox-js-open').addEventListener('click', () => {
        Lightbox.open({url: '<?= GetCurUrl('get_response=1') ?>', title: 'Открыто через Lightbox.open()', size: 'lg'});
    });
</script>

<h2 class="h5 mt-4">Галерея</h2>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="row">
            <?php foreach (range(251, 256) as $i => $imageId): ?>
                <a href="https://picsum.photos/id/<?= $imageId ?>/1200/768.jpg" data-toggle="lightbox" data-gallery="example-gallery" data-title="Фото <?= $i + 1 ?>" class="col-sm-4 mb-4">
                    <img src="https://picsum.photos/id/<?= $imageId ?>/600/400.jpg" class="img-fluid rounded" alt="Фото <?= $i + 1 ?>" loading="lazy">
                </a>
            <?php endforeach ?>
        </div>
    </div>
</div>

<h2 class="h5 mt-2">Как подключить</h2>
<?= DocCode(<<<'CODE'
    <!-- Картинка в окне (тип - по расширению в адресе; у адресов без расширения укажите data-type="image") -->
    <a href="/upl/photo.jpg" data-toggle="lightbox" data-title="Подпись">
        <img src="/upl/200x200/photo.jpg" alt="">
    </a>

    <!-- Галерея: одинаковое имя в data-gallery -->
    <a href="/upl/1.jpg" data-toggle="lightbox" data-gallery="product">…</a>
    <a href="/upl/2.jpg" data-toggle="lightbox" data-gallery="product">…</a>

    <!-- Страница по AJAX (вернуть HTML без главного шаблона: Config('is_load_in_main_tpl', false)) -->
    <a href="/feedback?modal=1" data-toggle="lightbox" data-title="Обратная связь" data-size="lg">Написать нам</a>

    <script>
        Lightbox.open({url: '/feedback?modal=1', title: 'Обратная связь', size: 'lg'}); // size: sm | lg | xl | fullscreen
        Lightbox.close();
    </script>
    CODE, 'html') ?>
