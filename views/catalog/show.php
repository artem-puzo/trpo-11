<article class="product">
    <p class="card__category"><?= htmlspecialchars($product->getCategoryName()) ?></p>
    <h1><?= htmlspecialchars($product->name) ?></h1>
    <p class="price price--big"><?= $product->getPriceText() ?></p>
    <?php if ($product->isInStock()): ?>
        <p class="stock">В наличии: <?= $product->stock ?> шт.</p>
    <?php else: ?>
        <p class="stock stock--out">Нет в наличии</p>
    <?php endif; ?>
    <p>Артикул: <?= $product->id ?></p>
    <a class="button" href="/catalog">← Назад в каталог</a>
</article>
