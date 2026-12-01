<?php // Появление блоков при прокрутке. Класс .js ставим в <head>, чтобы блоки с data-reveal
// не мигали до первой отрисовки; наблюдатель — в <bottom>, когда разметка уже есть.
// Стили: i/scss/home_page.scss (.js [data-reveal]). Задержку каскада задаёт style="--delay:.1s" ?>
<head>
    <script>document.documentElement.classList.add('js')</script>
</head>
<bottom>
    <script>
        (function () {
            var items = [].slice.call(document.querySelectorAll('[data-reveal]'));
            if (!items.length) {
                return;
            }

            // После появления снимаем data-reveal: пока он висит, правило [data-reveal]
            // перебивает собственные transition карточек и hover становится медленным
            function finish(item) {
                item.removeAttribute('data-reveal');
                item.classList.remove('is-revealed');
            }

            function reveal(item) {
                var style;
                var delay;
                var duration;

                item.classList.add('is-revealed');
                style = window.getComputedStyle(item);
                delay = parseFloat(style.transitionDelay) || 0;
                duration = parseFloat(style.transitionDuration) || 0;
                window.setTimeout(function () {
                    finish(item);
                }, (delay + duration) * 1000 + 100);
            }

            if (!('IntersectionObserver' in window) || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)) {
                items.forEach(finish);
                return;
            }

            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) {
                        return;
                    }
                    observer.unobserve(entry.target);
                    reveal(entry.target);
                });
            }, {rootMargin: '0px 0px -6% 0px', threshold: 0.06});

            items.forEach(function (item) {
                observer.observe(item);
            });
        })();
    </script>
</bottom>
