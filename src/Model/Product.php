<?php

namespace App\Model;

class Product
{
    public int $id;
    public string $name;
    public int $price;
    public ?Category $category; // null, если категории с таким id нет в categories.json
    public ?int $stock; // null, если в данных нет остатка

    public function __construct(int $id, string $name, int $price, ?Category $category, ?int $stock = null)
    {
        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
        $this->category = $category;
        $this->stock = $stock;
    }

    public function getPriceText(): string
    {
        return number_format($this->price, 0, ',', ' ') . ' ₽';
    }

    public function isInStock(): bool
    {
        // если остатка в данных нет, считаем что товар есть
        return $this->stock === null || $this->stock > 0;
    }

    public function hasStockInfo(): bool
    {
        return $this->stock !== null;
    }

    public function getCategoryName(): string
    {
        return $this->category !== null ? $this->category->name : 'Без категории';
    }
}
