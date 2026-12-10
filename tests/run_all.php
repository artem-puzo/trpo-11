<?php

$scripts = ['lint', 'check_architecture', 'check_routes', 'check_security', 'check_orders', 'check_cart', 'check_cases'];
$failed = 0;

foreach ($scripts as $script) {
    echo "=== $script\n";
    passthru(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__DIR__ . '/' . $script . '.php'), $code);
    if ($code !== 0) {
        $failed++;
    }
}

echo $failed === 0 ? "\nВсе проверки пройдены\n" : "\nПровалено наборов проверок: $failed\n";
exit($failed > 0 ? 1 : 0);
