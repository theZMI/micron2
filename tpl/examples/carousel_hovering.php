<p class="lead">Карусель переключает слайды, когда вы ведёте мышью по её ширине (левая треть - первый слайд, средняя - второй, правая - третий). Убрали мышку - снова первый. Свайп на телефоне работает.</p>
<p>Разметка - обычная Bootstrap-карусель с классом <code>carousel-with-hovering</code>; автопереключение выключено. Скрипт - <code>i/webpack/src/CarouselHovering.js</code>.</p>

<div id="carouselHoveringExample" class="carousel slide carousel-with-hovering" data-bs-ride="false">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#carouselHoveringExample" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Слайд 1"></button>
        <button type="button" data-bs-target="#carouselHoveringExample" data-bs-slide-to="1" aria-label="Слайд 2"></button>
        <button type="button" data-bs-target="#carouselHoveringExample" data-bs-slide-to="2" aria-label="Слайд 3"></button>
    </div>
    <div class="carousel-inner rounded-4" style="height: 280px;">
        <div class="carousel-item active h-100">
            <div class="h-100 d-flex align-items-center justify-content-center text-white fs-3" style="background: linear-gradient(135deg, #0066FF, #001B44);">Первый слайд</div>
        </div>
        <div class="carousel-item h-100">
            <div class="h-100 d-flex align-items-center justify-content-center text-white fs-3" style="background: linear-gradient(135deg, #2BA84A, #0B3D1B);">Второй слайд</div>
        </div>
        <div class="carousel-item h-100">
            <div class="h-100 d-flex align-items-center justify-content-center text-white fs-3" style="background: linear-gradient(135deg, #E5484D, #3D0B0E);">Третий слайд</div>
        </div>
    </div>
</div>
