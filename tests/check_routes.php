<?php

$root = dirname(__DIR__);
require_once $root . '/tests/support.php';

$server = startServer($root);
$failed = 0;

foreach (readCsv($root . '/data/route_tests.csv') as $row) {
    $post = $row['method'] === 'POST' ? ['product_id' => 1] : [];
    $response = request($server, $row['method'], $row['path'], $post);

    $failed += report(
        $response['status'] === (int) $row['expected_status'],
        $row['method'] . ' ' . $row['path'] . ': ожидался ' . $row['expected_status'] . ', получен ' . $response['status']
    );
}

$server['cookie'] = '';
$response = request($server, 'GET', '/cart/add?product_id=1');
$failed += report($response['status'] === 405, 'GET /cart/add: ожидался 405, получен ' . $response['status']);

$response = request($server, 'GET', '/cart');
$failed += report(strpos($response['body'], 'Корзина пуста') !== false, 'после GET /cart/add корзина осталась пустой');

stopServer($server);
exit($failed > 0 ? 1 : 0);
