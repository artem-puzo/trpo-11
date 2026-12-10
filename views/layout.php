<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> — <?= htmlspecialchars($storeName) ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <header class="header">
        <div class="container header__inner">
            <a class="header__logo" href="/"><?= htmlspecialchars($storeName) ?></a>
            <nav class="nav">
                <a href="/">Главная</a>
                <a href="/catalog">Каталог</a>
                <a href="/about">О магазине</a>
                <a href="/cart">Корзина (<span id="cart-count"><?= (int) $cartCount ?></span>)</a>
            </nav>
        </div>
    </header>

    <main class="container main">
        <?php if ($flash !== null): ?>
            <p class="notice notice--<?= htmlspecialchars($flash['type']) ?>"><?= htmlspecialchars($flash['text']) ?></p>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <footer class="footer">
        <div class="container">
            <?= htmlspecialchars($storeName) ?> · Практическая работа №7
        </div>
    </footer>
</body>
</html>
