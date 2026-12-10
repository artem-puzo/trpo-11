<section class="success">
    <h1>Заказ № <?= (int) $order['id'] ?> оформлен</h1>
    <p>Спасибо за покупку!</p>

    <table class="table">
        <tbody>
            <?php foreach ($order['items'] as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?> × <?= (int) $item['quantity'] ?></td>
                    <td><?= number_format($item['price'] * $item['quantity'], 0, ',', ' ') ?> ₽</td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td>Доставка: <?= htmlspecialchars($order['delivery']['title']) ?></td>
                <td><?= $order['delivery']['price'] === 0 ? 'бесплатно' : number_format($order['delivery']['price'], 0, ',', ' ') . ' ₽' ?></td>
            </tr>
        </tbody>
    </table>

    <p class="total">Итого: <strong><?= number_format($order['total'], 0, ',', ' ') ?> ₽</strong></p>
    <a class="button" href="/catalog">В каталог</a>
</section>
