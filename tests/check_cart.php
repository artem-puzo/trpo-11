<?php
// Проверка сценариев из data/cart_scenarios.json.
// Запуск: php tests/check_cart.php

use App\Model\CartService;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;

$root = dirname(__DIR__);
require_once $root . '/src/autoload.php';

$products = new ProductRepository($root . '/data/products.json', new CategoryRepository($root . '/data/categories.json'));
$scenarios = json_decode(file_get_contents($root . '/data/cart_scenarios.json'), true);

$failed = 0;

foreach ($scenarios as $number => $scenario) {
    $storage = []; // вместо настоящей сессии - обычный массив
    $cart = new CartService($storage, $products);

    foreach ($scenario['steps'] as $step) {
        $parts = explode(':', $step);

        if ($parts[0] === 'add') {
            $cart->add((int) $parts[1]);
        } elseif ($parts[0] === 'remove') {
            $cart->remove((int) $parts[1]);
        } elseif ($parts[0] === 'set') {
            $cart->setQuantity((int) $parts[1], (int) $parts[2]);
        }
    }

    $actual = $cart->quantities();
    $expected = $scenario['expected'];
    ksort($actual);
    ksort($expected);

    $ok = ($actual === $expected);
    echo ($ok ? 'OK   ' : 'FAIL ') . 'сценарий ' . ($number + 1) . ' [' . implode(', ', $scenario['steps']) . ']'
        . ': количество=' . $cart->count() . ', сумма=' . $cart->total() . " ₽\n";

    if (!$ok) {
        echo '     ожидалось ' . json_encode($expected) . ', получилось ' . json_encode($actual) . "\n";
        $failed++;
    }
}

// негативные проверки
$storage = [];
$cart = new CartService($storage, $products);
$cart->add(1);
$checks = [
    'добавить несуществующий товар 999' => $cart->add(999) === false,
    'количество 0' => $cart->setQuantity(1, 0) === false,
    'количество -5' => $cart->setQuantity(1, -5) === false,
    'удалить товара, которого нет в корзине' => $cart->remove(3) === false,
];
foreach ($checks as $name => $ok) {
    echo ($ok ? 'OK   ' : 'FAIL ') . "$name\n";
    if (!$ok) {
        $failed++;
    }
}

exit($failed > 0 ? 1 : 0);
