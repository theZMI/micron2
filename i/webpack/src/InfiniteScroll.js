// Бесконечная прокрутка каталога: пока JS работает, следующая страница товаров подгружается сама,
// а обычная пагинация прячется. Если fetch/IntersectionObserver нет или запрос упал - пагинация остаётся,
// сайт продолжает работать как обычно.

const NEXT_SELECTOR = 'a[title="Next page"]';

export default class InfiniteScroll {
    static init() {
        const grid = document.querySelector('.shop-page .product-grid');
        const pagination = document.querySelector('.shop-page .pagination');

        if (!grid || !pagination) {
            return;
        }

        // Без этих API оставляем обычную пагинацию
        if (!('IntersectionObserver' in window) || !('fetch' in window) || !('DOMParser' in window)) {
            return;
        }

        const sentinel = document.createElement('div');
        sentinel.className = 'infinite-sentinel';
        sentinel.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span>Загружаем ещё…</span>';
        grid.after(sentinel);

        let loading = false;
        let done = false;
        let loadedOnce = false;

        const observer = new IntersectionObserver((entries) => {
            if (entries.some((entry) => entry.isIntersecting)) {
                load();
            }
        }, {rootMargin: '600px 0px'});

        const nextLink = () => pagination.querySelector(NEXT_SELECTOR);

        // Товары закончились: просто убираем точку подгрузки, без подписи
        const finish = () => {
            done = true;
            sentinel.remove();
            observer.disconnect();
        };

        const fail = () => {
            // Не получилось - возвращаем обычную пагинацию и убираем точку подгрузки
            sentinel.remove();
            pagination.hidden = false;
            observer.disconnect();
        };

        const load = () => {
            const link = nextLink();

            if (!link || loading || done) {
                return;
            }

            loading = true;
            sentinel.classList.add('is-loading');

            fetch(link.href, {
                headers: {'X-Requested-With': 'XMLHttpRequest'},
                credentials: 'same-origin',
            })
                .then((response) => (response.ok ? response.text() : Promise.reject(response)))
                .then((html) => {
                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const nextGrid = doc.querySelector('.shop-page .product-grid');

                    if (!nextGrid || !nextGrid.children.length) {
                        fail();
                        return;
                    }

                    // Карточки следующей страницы - в текущую сетку
                    Array.prototype.slice.call(nextGrid.children).forEach((card) => grid.appendChild(card));

                    // Ссылки пагинации берём со следующей страницы: там уже «следующая» = +1
                    const nextPagination = doc.querySelector('.shop-page .pagination');
                    if (nextPagination) {
                        pagination.innerHTML = nextPagination.innerHTML;
                    }

                    // Подгрузка получилась - обычная пагинация больше не нужна
                    if (!loadedOnce) {
                        loadedOnce = true;
                        pagination.hidden = true;
                        const wrapper = pagination.closest('.mt-5');
                        if (wrapper) {
                            wrapper.hidden = true;
                        }
                    }

                    if (!nextLink()) {
                        finish();
                    }
                })
                .catch(fail)
                .finally(() => {
                    loading = false;
                    sentinel.classList.remove('is-loading');
                });
        };

        observer.observe(sentinel);
    }
}