<?php
// Проверка форм на клиенте штатными средствами браузера и Bootstrap 5 (раньше здесь был плагин validator.js для Bootstrap 3,
// с разметкой Bootstrap 5 он не работал). Форма с классом .needs-validation (или старым data-toggle="validator")
// не отправится, пока поля не пройдут проверку HTML5: required, type="email", pattern, minlength, min/max...
// Подсказки - блоки .invalid-feedback / .valid-feedback сразу после поля, их показывает Bootstrap.
?>
<head>
    <script>
        (function () {
            const selector = 'form.needs-validation, form[data-toggle="validator"]';

            // Фаза перехвата: проверка срабатывает раньше обработчиков самой формы (например, ajaxForm из jquery-form)
            document.addEventListener('submit', function (e) {
                const form = e.target;
                if (!(form instanceof HTMLFormElement) || !form.matches(selector)) {
                    return;
                }
                if (!form.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                }
                form.classList.add('was-validated');
            }, true);

            // Свои всплывающие подсказки браузера отключаем - ошибки показывает Bootstrap
            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll(selector).forEach(form => form.noValidate = true);
            });
        })();
    </script>
</head>
