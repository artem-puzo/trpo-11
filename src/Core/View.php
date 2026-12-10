<?php

namespace App\Core;

use RuntimeException;

class View
{
    private string $viewsDir;
    private array $shared = [];

    public function __construct(string $viewsDir)
    {
        $this->viewsDir = $viewsDir;
    }

    public function share(array $data): void
    {
        $this->shared = array_merge($this->shared, $data);
    }

    public function render(string $template, array $data = []): void
    {
        $file = $this->viewsDir . '/' . $template . '.php';

        if (!is_file($file)) {
            throw new RuntimeException('Шаблон не найден: ' . $template);
        }

        extract(array_merge($this->shared, $data));

        ob_start();
        require $file;
        $content = ob_get_clean();

        require $this->viewsDir . '/layout.php';
    }
}
