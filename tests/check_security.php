<?php

use App\Model\CartService;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;

$root = dirname(__DIR__);
require_once $root . '/src/autoload.php';
require_once $root . '/src/helpers.php';
require_once $root . '/tests/support.php';

$products = new ProductRepository($root . '/data/products.json', new CategoryRepository($root . '/data/categories.json'));
$cases = json_decode(file_get_contents($root . '/data/security_cases.json'), true);

$server = startServer($root);
$failed = 0;

foreach ($cases as $number => $case) {
    $title = 'случай ' . ($number + 1);
    $server['cookie'] = '';

    if (isset($case['input'])) {
        request($server, 'POST', '/cart/add', ['product_id' => 1]);
        $form = request($server, 'GET', '/checkout');
        preg_match('/name="_token" value="([a-f0-9]+)"/', $form['body'], $m);

        $response = request($server, 'POST', '/checkout', [
            '_token' => $m[1] ?? '',
            'name' => $case['input'],
            'email' => 'bad',
            'delivery' => 'pickup',
            'comment' => $case['input'],
        ]);

        $escaped = strpos($response['body'], '&lt;script&gt;alert(1)&lt;/script&gt;') !== false;
        $raw = strpos($response['body'], '<script>alert(1)') !== false;
        $failed += report($escaped && !$raw && e($case['input']) !== $case['input'], "$title (HTML в форме): строка экранирована");
    } elseif (isset($case['qty'])) {
        request($server, 'POST', '/cart/add', ['product_id' => 1]);
        $response = request($server, 'POST', '/cart/update', ['product_id' => 1, 'quantity' => $case['qty']]);
        $cart = request($server, 'GET', '/cart');

        $storage = [];
        $service = new CartService($storage, $products);
        $service->add(1);

        $unchanged = strpos($cart['body'], 'name="quantity" value="1"') !== false;
        $failed += report($response['status'] === 302 && $unchanged && $service->setQuantity(1, $case['qty']) === false, "$title (количество {$case['qty']}): отклонено, корзина не изменилась");
    } elseif (isset($case['product_id'])) {
        request($server, 'POST', '/cart/add', ['product_id' => $case['product_id']]);
        $cart = request($server, 'GET', '/cart');
        $page = request($server, 'GET', '/product?id=' . $case['product_id']);

        $storage = [];
        $service = new CartService($storage, $products);

        $failed += report(
            $page['status'] === 404 && strpos($cart['body'], 'Корзина пуста') !== false && $service->add($case['product_id']) === false,
            "$title (товар {$case['product_id']}): 404, в корзину не добавлен"
        );
    }
}

stopServer($server);
exit($failed > 0 ? 1 : 0);
