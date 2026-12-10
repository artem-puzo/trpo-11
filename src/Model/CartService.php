<?php

namespace App\Model;

use App\Repository\ProductRepository;

class CartService
{
    private array $items;
    private ProductRepository $products;

    public function __construct(array &$storage, ProductRepository $products)
    {
        if (!isset($storage['cart']) || !is_array($storage['cart'])) {
            $storage['cart'] = [];
        }

        $this->items = &$storage['cart'];
        $this->products = $products;
    }

    public function add(int $productId): bool
    {
        if ($this->products->find($productId) === null) {
            return false;
        }

        $this->items[$productId] = ($this->items[$productId] ?? 0) + 1;

        return true;
    }

    public function remove(int $productId): bool
    {
        if (!isset($this->items[$productId])) {
            return false;
        }

        unset($this->items[$productId]);

        return true;
    }

    public function setQuantity(int $productId, int $quantity): bool
    {
        if ($quantity < 1 || !isset($this->items[$productId])) {
            return false;
        }

        $this->items[$productId] = $quantity;

        return true;
    }

    public function clear(): void
    {
        $this->items = [];
    }

    public function quantities(): array
    {
        return $this->items;
    }

    public function count(): int
    {
        return array_sum($this->items);
    }

    public function isEmpty(): bool
    {
        return count($this->items) === 0;
    }

    public function lines(): array
    {
        $lines = [];

        foreach ($this->items as $productId => $quantity) {
            $product = $this->products->find((int) $productId);

            if ($product === null) {
                continue;
            }

            $lines[] = [
                'product' => $product,
                'quantity' => $quantity,
                'sum' => $product->price * $quantity,
            ];
        }

        return $lines;
    }

    public function total(): int
    {
        $total = 0;
        foreach ($this->lines() as $line) {
            $total += $line['sum'];
        }

        return $total;
    }

    public static function formatPrice(int $price): string
    {
        return number_format($price, 0, ',', ' ') . ' ₽';
    }
}
