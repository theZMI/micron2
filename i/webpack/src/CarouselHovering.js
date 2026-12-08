import $ from 'jquery';
import * as bootstrap from 'bootstrap';

/**
 * Карусель, которая листается при наведении мышью: .carousel-with-hovering с тремя слайдами.
 * Авто-переключение выключено, свайп на телефоне остаётся. Пример - /examples/carousel_hovering
 */
export default function () {
    $('.carousel-with-hovering').each(function () {
        const carouselInner = $(this).find('.carousel-inner');
        const items = $(this).find('.carousel-item');
        const indicators = $(this).find('.carousel-indicators button');

        const setActiveSlide = index => {
            items.removeClass('active').eq(index).addClass('active');
            indicators.removeClass('active').eq(index).addClass('active');
        };

        // Показываем слайд, соответствующий трети ширины под курсором
        carouselInner.on('mousemove', function (e) {
            const offset = $(this).offset();
            const third = $(this).width() / 3;
            const x = e.pageX - offset.left;
            setActiveSlide(x < third ? 0 : (x < 2 * third ? 1 : 2));
        });

        // Убрали мышку - вернулись к первому слайду
        carouselInner.on('mouseleave', () => setActiveSlide(0));

        // Инициализируем карусель сами: авто-скроллинг не нужен, touch - нужен
        bootstrap.Carousel.getOrCreateInstance(this, {interval: false, touch: true});
    });
}
