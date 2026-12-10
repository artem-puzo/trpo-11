<article class="product">
    <?php if ($product->category !== null): ?>
        <p class="card__category"><?= htmlspecialchars($product->getCategoryName()) ?></p>
    <?php endif; ?>
    <h1><?= htmlspecialchars($product->name) ?></h1>
    <p class="price price--big"><?= $product->getPriceText() ?></p>
    <?php if (!$product->hasStockInfo()): ?>
<?php elseif ($product->isInStock()): ?>
        <p class="stock">В наличии: <?= $product->stock ?> шт.</p>
    <?php else: ?>
        <p class="stock stock--out">Нет в наличии</p>
    <?php endif; ?>
    <p>Артикул: <?= $product->id ?></p>
    <form method="post" action="/cart/add">
        <input type="hidden" name="product_id" value="<?= $product->id ?>">
        <input type="hidden" name="back" value="<?= htmlspecialchars($backUrl) ?>">
        <button class="button button--small" type="submit">В корзину</button>
    </form>
    <a class="button" href="/catalog">← Назад в каталог</a>
</article>
