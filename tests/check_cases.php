<?php
// Проверка сценариев из data/catalog_cases.csv.
// Используется набор товаров из работы 8 (products-catalog.json): в новом products.json нет категорий.
// Запуск: php tests/check_cases.php

use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;

$root = dirname(__DIR__);
require_once $root . '/src/autoload.php';

$categories = new CategoryRepository($root . '/data/categories.json');
$products = new ProductRepository($root . '/data/products-catalog.json', $categories);

$lines = file($root . '/data/catalog_cases.csv', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
array_shift($lines); // заголовок: case;category;sort;expected_min

$failed = 0;

foreach ($lines as $line) {
    $line = preg_replace('/^\xEF\xBB\xBF/', '', $line);
    [$case, $category, $sort, $expectedMin] = explode(';', $line);

    $categoryId = $category === '' ? null : (int) $category;
    $found = $products->findAll($categoryId, $sort);
    $count = count($found);

    $ok = $count >= (int) $expectedMin;
    // если ждали 0, то список должен быть пустым (корректное пустое состояние)
    if ((int) $expectedMin === 0) {
        $ok = ($count === 0);
    }

    echo ($ok ? 'OK   ' : 'FAIL ') . "$case: категория=" . ($category === '' ? '-' : $category) . ", сортировка=$sort, найдено=$count, ожидалось не меньше $expectedMin\n";

    if (!$ok) {
        $failed++;
    }
}

exit($failed > 0 ? 1 : 0);
