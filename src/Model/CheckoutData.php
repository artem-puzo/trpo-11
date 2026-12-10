<?php

namespace App\Model;

// Данные формы заказа. Объект создаём только после успешной валидации.
class CheckoutData
{
    // контакт
    public string $name;
    public string $email;
    // доставка
    public string $delivery; // id способа из delivery_methods.json
    public string $address;  // для самовывоза пустой
    public string $comment;

    public function __construct(string $name, string $email, string $delivery, string $address = '', string $comment = '')
    {
        $this->name = $name;
        $this->email = $email;
        $this->delivery = $delivery;
        $this->address = $address;
        $this->comment = $comment;
    }
}
