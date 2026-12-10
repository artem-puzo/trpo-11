<?php

class Product
{
    public int $id;
    public string $title;
    public int $price;

    public function __construct(int $id, string $title, int $price)
    {
        $this->id = $id;
        $this->title = $title;
        $this->price = $price;
    }

    public function getPriceText(): string
    {
        return number_format($this->price, 0, ',', ' ') . ' ₽';
    }
}
