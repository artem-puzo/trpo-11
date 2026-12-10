<?php
// Проверка сценариев из data/order_cases.json и несколько дополнительных.
// Запуск: php tests/check_orders.php

use App\Repository\DeliveryMethodRepository;
use App\Validator\OrderValidator;

$root = dirname(__DIR__);
require_once $root . '/src/autoload.php';

$methods = new DeliveryMethodRepository($root . '/data/delivery_methods.json');
$validator = new OrderValidator($methods->all());

$failed = 0;

function report(bool $ok, string $text): int
{
    echo ($ok ? 'OK   ' : 'FAIL ') . $text . "\n";
    return $ok ? 0 : 1;
}

// сценарии из dataset
$cases = json_decode(file_get_contents($root . '/data/order_cases.json'), true);
foreach ($cases as $case) {
    $data = $validator->normalize($case['input']);
    $errors = $validator->validate($data);
    $valid = ($errors === []);

    $failed += report($valid === $case['valid'], $case['case'] . ': ожидалось ' . ($case['valid'] ? 'valid' : 'invalid') . ', ошибки: ' . json_encode(array_keys($errors)));
}

// дополнительные проверки
$extra = [
    'неизвестный способ доставки' => [['name' => 'Иван', 'email' => 'ivan@example.test', 'delivery' => 'rocket'], 'delivery'],
    'имя из пробелов' => [['name' => '   ', 'email' => 'ivan@example.test', 'delivery' => 'pickup'], 'name'],
    'курьер без адреса' => [['name' => 'Иван', 'email' => 'ivan@example.test', 'delivery' => 'courier'], 'address'],
    'в поле пришёл массив' => [['name' => ['x'], 'email' => 'ivan@example.test', 'delivery' => 'pickup'], 'name'],
];
foreach ($extra as $title => [$input, $field]) {
    $errors = $validator->validate($validator->normalize($input));
    $failed += report(isset($errors[$field]), "$title -> ошибка в поле $field");
}

$errors = $validator->validate($validator->normalize(['name' => 'Иван', 'email' => 'ivan@example.test', 'delivery' => 'courier', 'address' => 'Москва, ул. Ленина, 1']));
$failed += report($errors === [], 'курьер с адресом -> без ошибок');

exit($failed > 0 ? 1 : 0);
