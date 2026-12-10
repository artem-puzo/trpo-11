<h1>Каталог</h1>

<?php if ($error !== null): ?>
    <p class="notice notice--error">Не удалось загрузить каталог: <?= htmlspecialchars($error) ?></p>
<?php else: ?>
    <div class="filters">
        <div class="filters__row">
            <span class="filters__label">Категория:</span>
            <?php foreach ($categoryLinks as $link): ?>
                <a class="chip<?= $link['active'] ? ' chip--active' : '' ?>" href="<?= htmlspecialchars($link['url']) ?>"><?= htmlspecialchars($link['name']) ?></a>
            <?php endforeach; ?>
        </div>
        <div class="filters__row">
            <span class="filters__label">Сортировка:</span>
            <?php foreach ($sortLinks as $link): ?>
                <a class="chip<?= $link['active'] ? ' chip--active' : '' ?>" href="<?= htmlspecialchars($link['url']) ?>"><?= htmlspecialchars($link['name']) ?></a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if (count($products) === 0): ?>
        <p class="empty">Товаров не найдено. Попробуйте другую категорию.</p>
    <?php else: ?>
        <p class="count">Найдено товаров: <?= count($products) ?></p>
        <div class="cards">
            <?php foreach ($products as $product): ?>
                <article class="card">
                    <?php if ($product->category !== null): ?>
                        <p class="card__category"><?= htmlspecialchars($product->getCategoryName()) ?></p>
                    <?php endif; ?>
                    <h3><a href="/product?id=<?= $product->id ?>"><?= htmlspecialchars($product->name) ?></a></h3>
                    <p class="price"><?= $product->getPriceText() ?></p>
                    <?php if (!$product->hasStockInfo()): ?>
<?php elseif ($product->isInStock()): ?>
                        <p class="stock">В наличии: <?= $product->stock ?> шт.</p>
                    <?php else: ?>
                        <p class="stock stock--out">Нет в наличии</p>
                    <?php endif; ?>
                    <form method="post" action="/cart/add">
                        <input type="hidden" name="product_id" value="<?= $product->id ?>">
                        <input type="hidden" name="back" value="<?= htmlspecialchars($backUrl) ?>">
                        <button class="button button--small" type="submit">В корзину</button>
                    </form>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>
