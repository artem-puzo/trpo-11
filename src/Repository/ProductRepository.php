<?php

namespace App\Repository;

use App\Model\Product;
use RuntimeException;

class ProductRepository
{
    private string $file;
    private CategoryRepository $categories;

    public function __construct(string $file, CategoryRepository $categories)
    {
        $this->file = $file;
        $this->categories = $categories;
    }

    // все товары из products.json в виде объектов Product
    public function all(): array
    {
        if (!is_file($this->file)) {
            throw new RuntimeException('Не найден файл товаров');
        }

        $rows = json_decode(file_get_contents($this->file), true);
        if (!is_array($rows)) {
            throw new RuntimeException('Файл товаров повреждён');
        }

        $products = [];
        foreach ($rows as $row) {
            $products[] = new Product(
                (int) $row['id'],
                (string) $row['name'],
                (int) $row['price'],
                isset($row['category_id']) ? $this->categories->find((int) $row['category_id']) : null,
                isset($row['stock']) ? (int) $row['stock'] : null
            );
        }

        return $products;
    }

    public function find(int $id): ?Product
    {
        foreach ($this->all() as $product) {
            if ($product->id === $id) {
                return $product;
            }
        }

        return null;
    }

    // фильтр по категории (null - без фильтра) и сортировка: name, price, price_desc
    public function findAll(?int $categoryId = null, string $sort = 'name'): array
    {
        $products = $this->all();

        if ($categoryId !== null) {
            $products = array_filter($products, function (Product $p) use ($categoryId) {
                return $p->category !== null && $p->category->id === $categoryId;
            });
        }

        // после array_filter ключи идут с пропусками, поэтому сбрасываем их
        $products = array_values($products);

        if ($sort === 'price') {
            usort($products, fn($a, $b) => $a->price <=> $b->price);
        } elseif ($sort === 'price_desc') {
            usort($products, fn($a, $b) => $b->price <=> $a->price);
        } else {
            // "Продукт 10" должен идти после "Продукт 9", поэтому natural-сравнение
            usort($products, fn($a, $b) => strnatcasecmp($a->name, $b->name));
        }

        return $products;
    }
}
