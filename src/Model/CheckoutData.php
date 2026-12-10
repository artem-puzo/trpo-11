<?php

namespace App\Model;

class CheckoutData
{
    public string $name;
    public string $email;
    public string $delivery;
    public string $address;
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
