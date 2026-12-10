<section class="error">
    <h1>Товар не найден</h1>
    <?php if ($error !== null): ?>
        <p>Ошибка данных: <?= htmlspecialchars($error) ?></p>
    <?php else: ?>
        <p>Товара с таким номером нет в каталоге.</p>
    <?php endif; ?>
    <a class="button" href="/catalog">Вернуться в каталог</a>
</section>
