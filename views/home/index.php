<section class="hero">
    <img class="hero__img" src="/assets/shop-logo.svg" alt="Логотип магазина">
    <h1><?= htmlspecialchars($page['store_name']) ?></h1>
    <p class="hero__text"><?= htmlspecialchars($page['tagline']) ?></p>
    <a class="button" href="/catalog">Перейти в каталог</a>
</section>

<section>
    <h2>Преимущества</h2>
    <?php if (count($page['benefits']) === 0): ?>
        <p class="empty">Список преимуществ пока пуст.</p>
    <?php else: ?>
        <div class="cards">
            <?php foreach ($page['benefits'] as $benefit): ?>
                <article class="card"><?= htmlspecialchars($benefit) ?></article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
