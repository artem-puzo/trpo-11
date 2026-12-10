<?php

namespace App\Repository;

use App\Model\DeliveryMethod;
use RuntimeException;

class DeliveryMethodRepository
{
    private string $file;

    public function __construct(string $file)
    {
        $this->file = $file;
    }

    // массив DeliveryMethod, ключ - id способа ("pickup", "courier")
    public function all(): array
    {
        if (!is_file($this->file)) {
            throw new RuntimeException('Не найден файл способов доставки');
        }

        $rows = json_decode(file_get_contents($this->file), true);
        if (!is_array($rows)) {
            throw new RuntimeException('Файл способов доставки повреждён');
        }

        $methods = [];
        foreach ($rows as $row) {
            $method = new DeliveryMethod((string) $row['id'], (string) $row['title'], (int) $row['price']);
            $methods[$method->id] = $method;
        }

        return $methods;
    }

    public function find(string $id): ?DeliveryMethod
    {
        return $this->all()[$id] ?? null;
    }
}
