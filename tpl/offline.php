<!doctype html>
<html lang="<?= LANG ?>">
<head>
    <meta charset="<?= Config('charset') ?>">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Нет интернета</title>
    <style>
        * { box-sizing: border-box; }

        body {
            background: var(--bs-body-bg, #FFF);
            color: var(--bs-body-color, #000);
            font-family: "PT Sans", "Helvetica Neue", Helvetica, Arial, sans-serif;
            min-height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .offline {
            max-width: 420px;
            text-align: center;
        }

        .offline img {
            width: 100%;
            height: auto;
            border-radius: 15px;
        }

        .offline h1 {
            margin: 0 0 12px;
            font-size: 28px;
            line-height: 1.1;
        }

        .offline p {
            margin: 0 0 24px;
            font-size: 17px;
            opacity: 0.7;
        }

        .offline button {
            border: none;
            background: #0066FF;
            color: #FFF;
            padding: 13px 35px;
            border-radius: 30px;
            font-size: 17px;
            cursor: pointer;
        }
    </style>
</head>
<body>
<div class="offline">
    <?php if ($imageNoInternet): ?>
        <img src="<?= $imageNoInternet ?>" alt="Нет интернета">
    <?php endif ?>
    <h1>Нет интернета</h1>
    <p>Проверьте подключение к сети - и обновите страницу.</p>
    <button type="button" onclick="location.reload()">Обновить</button>
</div>
</body>
</html>
