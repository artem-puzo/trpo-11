<h1>Корзина</h1>

<table class="table">
    <thead>
        <tr>
            <th>Товар</th>
            <th>Цена</th>
            <th>Количество</th>
            <th>Сумма</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($lines as $line): ?>
            <tr>
                <td><a href="/product?id=<?= $line['product']->id ?>"><?= htmlspecialchars($line['product']->name) ?></a></td>
                <td><?= $line['product']->getPriceText() ?></td>
                <td>
                    <form class="inline-form" method="post" action="/cart/update">
                        <input type="hidden" name="product_id" value="<?= $line['product']->id ?>">
                        <input class="qty" type="number" name="quantity" value="<?= $line['quantity'] ?>" min="1">
                        <button class="button button--small" type="submit">Изменить</button>
                    </form>
                </td>
                <td><?= number_format($line['sum'], 0, ',', ' ') ?> ₽</td>
                <td>
                    <form method="post" action="/cart/remove">
                        <input type="hidden" name="product_id" value="<?= $line['product']->id ?>">
                        <button class="button button--danger button--small" type="submit">Удалить</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p class="total">Итого: <strong><?= $total ?></strong></p>
<a class="button" href="/catalog">Продолжить покупки</a>
<a class="button button--accent" href="/checkout">Оформить заказ</a>
