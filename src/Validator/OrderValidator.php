<?php

namespace App\Validator;

class OrderValidator
{
    private array $deliveryMethods;

    public function __construct(array $deliveryMethods)
    {
        $this->deliveryMethods = $deliveryMethods;
    }

    public function normalize(array $input): array
    {
        $result = [];

        foreach (['name', 'email', 'delivery', 'address', 'comment'] as $field) {
            $value = $input[$field] ?? '';
            $result[$field] = is_string($value) ? trim($value) : '';
        }

        return $result;
    }

    private function length(string $text): int
    {
        return preg_match_all('/./su', $text);
    }

    public function validate(array $data): array
    {
        $errors = [];

        if ($data['name'] === '') {
            $errors['name'] = 'Введите имя';
        } elseif ($this->length($data['name']) < 2 || $this->length($data['name']) > 50) {
            $errors['name'] = 'Имя должно быть от 2 до 50 символов';
        }

        if ($data['email'] === '') {
            $errors['email'] = 'Введите email';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Проверьте email, он написан неверно';
        }

        if ($data['delivery'] === '') {
            $errors['delivery'] = 'Выберите способ получения';
        } elseif (!isset($this->deliveryMethods[$data['delivery']])) {
            $errors['delivery'] = 'Такого способа доставки нет';
        } elseif ($this->deliveryMethods[$data['delivery']]->needsAddress()) {
            if ($data['address'] === '') {
                $errors['address'] = 'Укажите адрес доставки';
            } elseif ($this->length($data['address']) < 5) {
                $errors['address'] = 'Адрес слишком короткий';
            }
        }

        if ($this->length($data['comment']) > 300) {
            $errors['comment'] = 'Комментарий не длиннее 300 символов';
        }

        return $errors;
    }
}
