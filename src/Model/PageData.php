<?php

// Читает data/pages.json. Пока это не полноценная модель (будет в следующей работе)
class PageData
{
    private string $file;

    public function __construct(string $file)
    {
        $this->file = $file;
    }

    public function load(): array
    {
        // значения по умолчанию, если файла нет или json сломан
        $default = [
            'store_name' => 'Магазин',
            'tagline' => '',
            'benefits' => [],
        ];

        if (!is_file($this->file)) {
            return $default;
        }

        $data = json_decode(file_get_contents($this->file), true);
        if (!is_array($data)) {
            return $default;
        }

        return array_merge($default, $data);
    }
}
