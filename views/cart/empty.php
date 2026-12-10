<section class="error">
    <h1>Корзина пуста</h1>
    <?php if (isset($error)): ?>
        <p class="notice notice--error">Ошибка данных: <?= htmlspecialchars($error) ?></p>
    <?php else: ?>
        <p>Вы ещё ничего не добавили.</p>
    <?php endif; ?>
    <a class="button" href="/catalog">Перейти в каталог</a>
</section>
