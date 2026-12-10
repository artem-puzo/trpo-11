<h1>Оформление заказа</h1>

<?php if (isset($errors['form'])): ?>
    <p class="notice notice--error"><?= htmlspecialchars($errors['form']) ?></p>
<?php endif; ?>

<div class="checkout">
    <form class="form" method="post" action="/checkout" novalidate>
        <input type="hidden" name="_token" value="<?= htmlspecialchars($token) ?>">

        <h2>Контакты</h2>

        <div class="field<?= isset($errors['name']) ? ' field--error' : '' ?>">
            <label for="name">Имя</label>
            <input id="name" type="text" name="name" value="<?= htmlspecialchars($old['name'] ?? '') ?>">
            <?php if (isset($errors['name'])): ?>
                <span class="field__error"><?= htmlspecialchars($errors['name']) ?></span>
            <?php endif; ?>
        </div>

        <div class="field<?= isset($errors['email']) ? ' field--error' : '' ?>">
            <label for="email">Email</label>
            <input id="email" type="text" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>">
            <?php if (isset($errors['email'])): ?>
                <span class="field__error"><?= htmlspecialchars($errors['email']) ?></span>
            <?php endif; ?>
        </div>

        <h2>Получение</h2>

        <div class="field<?= isset($errors['delivery']) ? ' field--error' : '' ?>">
            <?php foreach ($deliveryMethods as $method): ?>
                <label class="radio">
                    <input type="radio" name="delivery" value="<?= htmlspecialchars($method->id) ?>"<?= ($old['delivery'] ?? '') === $method->id ? ' checked' : '' ?>>
                    <?= htmlspecialchars($method->title) ?> — <?= $method->getPriceText() ?>
                </label>
            <?php endforeach; ?>
            <?php if (isset($errors['delivery'])): ?>
                <span class="field__error"><?= htmlspecialchars($errors['delivery']) ?></span>
            <?php endif; ?>
        </div>

        <div class="field<?= isset($errors['address']) ? ' field--error' : '' ?>">
            <label for="address">Адрес доставки (только для курьера)</label>
            <input id="address" type="text" name="address" value="<?= htmlspecialchars($old['address'] ?? '') ?>">
            <?php if (isset($errors['address'])): ?>
                <span class="field__error"><?= htmlspecialchars($errors['address']) ?></span>
            <?php endif; ?>
        </div>

        <div class="field<?= isset($errors['comment']) ? ' field--error' : '' ?>">
            <label for="comment">Комментарий</label>
            <textarea id="comment" name="comment" rows="3"><?= htmlspecialchars($old['comment'] ?? '') ?></textarea>
            <?php if (isset($errors['comment'])): ?>
                <span class="field__error"><?= htmlspecialchars($errors['comment']) ?></span>
            <?php endif; ?>
        </div>

        <button class="button" type="submit">Оформить заказ</button>
    </form>

    <aside class="summary">
        <h2>Ваш заказ</h2>
        <ul>
            <?php foreach ($lines as $line): ?>
                <li><?= htmlspecialchars($line['product']->name) ?> × <?= $line['quantity'] ?></li>
            <?php endforeach; ?>
        </ul>
        <p>Товары: <strong><?= $itemsTotal ?></strong></p>
        <p class="hint">Стоимость доставки добавится к сумме при оформлении.</p>
        <a href="/cart">← Вернуться в корзину</a>
    </aside>
</div>
