<?php

namespace App\Validator;

class OrderValidator
{
    private array $deliveryMethods; // [id => DeliveryMethod]

    public function __construct(array $deliveryMethods)
    {
        $this->deliveryMethods = $deliveryMethods;
    }

    // Убираем пробелы по краям и приводим всё к строкам.
    // Так в остальном коде не нужно проверять, что в поле пришёл массив или null.
    public function normalize(array $input): array
    {
        $result = [];

        foreach (['name', 'email', 'delivery', 'address', 'comment'] as $field) {
            $value = $input[$field] ?? '';
            $result[$field] = is_string($value) ? trim($value) : '';
        }

        return $result;
    }

    // Длина строки в символах (кириллица считается правильно).
    // mb_strlen не используем: на некоторых установках PHP расширение mbstring выключено.
    private function length(string $text): int
    {
        return preg_match_all('/./su', $text);
    }

    // Возвращает массив ошибок ['поле' => 'сообщение']. Пустой массив - всё верно.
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
            // адрес обязателен только если нужна доставка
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
