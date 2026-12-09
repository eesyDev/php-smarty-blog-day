<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{block name=title}Блог{/block}</title>
    <link rel="stylesheet" href="/css/main.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <a class="header__logo" href="/">Блог</a>
        </div>
    </header>

    <main class="container main">
        {block name=content}{/block}
    </main>

    <footer class="footer">
        <div class="container">Тестовое задание: PHP + Smarty + MySQL</div>
    </footer>
</body>
</html>
