<?php

namespace App\Model;

use App\Repository\ProductRepository;

// Вся логика корзины в одном месте: изменение состояния и расчёт сумм.
// В session лежит только массив "id товара => количество", например [1 => 2, 4 => 1].
class CartService
{
    private array $items; // ссылка на $_SESSION['cart'] (или на любой массив в тестах)
    private ProductRepository $products;

    // $storage передаём по ссылке, чтобы изменения попадали прямо в сессию
    public function __construct(array &$storage, ProductRepository $products)
    {
        if (!isset($storage['cart']) || !is_array($storage['cart'])) {
            $storage['cart'] = []; // нет ключа в сессии - начинаем с пустой корзины
        }

        $this->items = &$storage['cart'];
        $this->products = $products;
    }

    // добавить один экземпляр товара; false, если такого товара нет в products.json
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

    // количество должно быть целым числом больше нуля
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

    // [id => количество]
    public function quantities(): array
    {
        return $this->items;
    }

    // общее количество штук (для счётчика в шапке)
    public function count(): int
    {
        return array_sum($this->items);
    }

    public function isEmpty(): bool
    {
        return count($this->items) === 0;
    }

    // строки для таблицы: товар, количество и сумма по позиции
    public function lines(): array
    {
        $lines = [];

        foreach ($this->items as $productId => $quantity) {
            $product = $this->products->find((int) $productId);

            if ($product === null) {
                continue; // товар пропал из данных - в таблицу не выводим
            }

            $lines[] = [
                'product' => $product,
                'quantity' => $quantity,
                'sum' => $product->price * $quantity,
            ];
        }

        return $lines;
    }

    // итоговая стоимость корзины. Считается только здесь, во view суммы не считаются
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
