<head>
    <script>
        // Плагин jquery-form (подключён в webpack): ajaxForm() отправляет форму через AJAX по её action/method.
        // Опции: beforeSubmit, success, url, type, dataType ('json', 'xml', 'script'), clearForm, resetForm, timeout и любые опции $.ajax
        $(function () {
            // Ответ - HTML/текст
            $('#myForm1').ajaxForm({
                beforeSubmit: function (formData) {
                    // formData - массив полей формы; вернуть false - отменить отправку
                    return formData.length > 0;
                },
                success: function (responseText, statusText) {
                    $('#my-alert')
                        .removeClass('d-none')
                        .html('status: ' + statusText + '<br>responseText: ' + responseText);
                }
            });

            // Ответ - JSON (сервер отдаёт Content-Type: application/json, плагин разбирает его сам)
            $('#myForm2').ajaxForm({
                success: function (jsonResponse) {
                    if (!jsonResponse.is_success) {
                        return;
                    }
                    $('#my-alert-2')
                        .removeClass('d-none')
                        .html(jsonResponse.response + '<br>Весь ответ: ' + JSON.stringify(jsonResponse));
                }
            });
        });
    </script>
</head>

<h2 class="h4 mb-3">Ответ в HTML</h2>
<div class="alert alert-primary d-none" role="alert" id="my-alert"></div>
<form action="<?= GetCurUrl('get_response=1') ?>" method="post" id="myForm1" class="mb-5">
    <input type="hidden" name="param_1" value="Hello">
    <input type="hidden" name="param_2" value="World">
    <input type="hidden" name="param_3" value="<?= date('d-m-Y H:i:s') ?>">
    <button type="submit" class="btn btn-primary">Отправить</button>
</form>

<h2 class="h4 mb-3">Ответ в JSON</h2>
<div class="alert alert-primary d-none" role="alert" id="my-alert-2"></div>
<form action="<?= GetCurUrl('get_response=1&type=json') ?>" method="post" id="myForm2">
    <input type="hidden" name="param_1" value="Hello">
    <input type="hidden" name="param_2" value="World">
    <input type="hidden" name="param_3" value="<?= date('d-m-Y H:i:s') ?>">
    <button type="submit" class="btn btn-primary">Отправить</button>
</form>
