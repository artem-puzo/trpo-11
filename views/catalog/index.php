<h1>Каталог</h1>

<?php if (count($products) === 0): ?>
    <p class="empty">Товаров пока нет.</p>
<?php else: ?>
    <div class="cards">
        <?php foreach ($products as $product): ?>
            <article class="card">
                <h3><?= htmlspecialchars($product->title) ?></h3>
                <p class="price"><?= $product->getPriceText() ?></p>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
