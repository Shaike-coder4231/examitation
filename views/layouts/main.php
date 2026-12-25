<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(APP_NAME) ?> — Аренда самокатов</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header class="topbar">
    <span class="logo">🛴 ScooterShare</span>
    <nav>
        <a href="/scooters/list">Самокаты</a>
        <a href="/trips/list">Поездки</a>
        <a href="/favorites">Избранное</a>
        <a href="/scooters/create">+ Добавить</a>
    </nav>
</header>
<main class="container">
    <?= $content ?>
</main>
<footer class="footer">Вариант 5 · MVC · PHP 8 + MySQL</footer>
</body>
</html>