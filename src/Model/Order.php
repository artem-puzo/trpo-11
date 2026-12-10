<?php

namespace App\Model;

class Order
{
    public int $id;
    public CheckoutData $customer;
    public string $deliveryTitle;
    public int $deliveryPrice;
    public array $items;
    public int $itemsTotal;
    public string $createdAt;

    public function __construct(int $id, CheckoutData $customer, DeliveryMethod $delivery, array $items, string $createdAt)
    {
        $this->id = $id;
        $this->customer = $customer;
        $this->deliveryTitle = $delivery->title;
        $this->deliveryPrice = $delivery->price;
        $this->items = $items;
        $this->createdAt = $createdAt;

        $this->itemsTotal = 0;
        foreach ($items as $item) {
            $this->itemsTotal += $item['price'] * $item['quantity'];
        }
    }

    public function getTotal(): int
    {
        return $this->itemsTotal + $this->deliveryPrice;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'created_at' => $this->createdAt,
            'customer' => [
                'name' => $this->customer->name,
                'email' => $this->customer->email,
            ],
            'delivery' => [
                'id' => $this->customer->delivery,
                'title' => $this->deliveryTitle,
                'price' => $this->deliveryPrice,
                'address' => $this->customer->address,
            ],
            'comment' => $this->customer->comment,
            'items' => $this->items,
            'items_total' => $this->itemsTotal,
            'total' => $this->getTotal(),
        ];
    }
}
