<?php
// 404.php
// Пользовательская страница ошибки 404. Подключается через директиву
// ErrorDocument 404 /404.php в .htaccess.

http_response_code(404);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, follow">
    <title>Страница не найдена — Агрофермер</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .error-page {
            min-height: 70vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 40px 20px;
        }
        .error-code {
            font-family: var(--font-heading);
            font-size: 5rem;
            color: var(--color-accent);
            margin: 0;
            line-height: 1;
        }
        .error-page p { color: var(--color-text-muted); max-width: 480px; }
    </style>
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <a href="index.php" class="logo"><span class="logo-icon">🌾</span> Агрофермер</a>
    </div>
</header>

<main class="error-page">
    <p class="error-code">404</p>
    <h1>Страница не найдена</h1>
    <p>Возможно, ссылка устарела или адрес введён с ошибкой. Проверьте адрес или вернитесь на главную — там есть каталог, информация о компании и контакты.</p>
    <a href="index.php" class="btn btn-primary">На главную</a>
</main>

</body>
</html>
