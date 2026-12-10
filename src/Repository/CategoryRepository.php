<?php

namespace App\Repository;

use App\Model\Category;
use RuntimeException;

class CategoryRepository
{
    private string $file;
    private ?array $categories = null; // кэш, чтобы не читать файл несколько раз

    public function __construct(string $file)
    {
        $this->file = $file;
    }

    // возвращает массив Category, ключ - id категории
    public function all(): array
    {
        if ($this->categories !== null) {
            return $this->categories;
        }

        if (!is_file($this->file)) {
            throw new RuntimeException('Не найден файл категорий');
        }

        $rows = json_decode(file_get_contents($this->file), true);
        if (!is_array($rows)) {
            throw new RuntimeException('Файл категорий повреждён');
        }

        $this->categories = [];
        foreach ($rows as $row) {
            $category = new Category((int) $row['id'], (string) $row['name']);
            $this->categories[$category->id] = $category;
        }

        return $this->categories;
    }

    public function find(int $id): ?Category
    {
        return $this->all()[$id] ?? null;
    }
}
