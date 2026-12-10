<?php

namespace App\Service;

use App\Model\CartService;
use App\Model\CheckoutData;
use App\Model\Order;
use App\Repository\DeliveryMethodRepository;
use App\Repository\OrderRepository;
use RuntimeException;

class OrderService
{
    private OrderRepository $orders;
    private DeliveryMethodRepository $deliveryMethods;

    public function __construct(OrderRepository $orders, DeliveryMethodRepository $deliveryMethods)
    {
        $this->orders = $orders;
        $this->deliveryMethods = $deliveryMethods;
    }

    // Создаёт заказ из корзины и данных формы (данные уже прошли валидацию).
    // Корзина очищается только после того, как заказ записан в файл.
    public function create(CheckoutData $data, CartService $cart): Order
    {
        $delivery = $this->deliveryMethods->find($data->delivery);
        if ($delivery === null) {
            throw new RuntimeException('Способ доставки не найден');
        }

        $items = [];
        foreach ($cart->lines() as $line) {
            $items[] = [
                'id' => $line['product']->id,
                'name' => $line['product']->name,
                'price' => $line['product']->price,
                'quantity' => $line['quantity'],
            ];
        }

        if (count($items) === 0) {
            throw new RuntimeException('Корзина пуста');
        }

        $order = new Order(0, $data, $delivery, $items, date('Y-m-d H:i:s'));
        $this->orders->save($order); // тут присваивается номер

        $cart->clear();

        return $order;
    }
}
