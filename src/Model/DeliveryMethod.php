<?php

namespace App\Model;

class DeliveryMethod
{
    public string $id;
    public string $title;
    public int $price;

    public function __construct(string $id, string $title, int $price)
    {
        $this->id = $id;
        $this->title = $title;
        $this->price = $price;
    }

    // courier - единственный способ, для которого нужен адрес
    public function needsAddress(): bool
    {
        return $this->id === 'courier';
    }

    public function getPriceText(): string
    {
        return $this->price === 0 ? 'бесплатно' : CartService::formatPrice($this->price);
    }
}
