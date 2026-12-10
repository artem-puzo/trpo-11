<?php

namespace App\Core;

class View
{
    private string $viewsDir;

    public function __construct(string $viewsDir)
    {
        $this->viewsDir = $viewsDir;
    }

    // render('catalog/index', ['title' => 'Каталог'])
    // данные из массива становятся переменными внутри шаблона
    public function render(string $template, array $data = []): void
    {
        $file = $this->viewsDir . '/' . $template . '.php';

        if (!is_file($file)) {
            http_response_code(500);
            echo 'Шаблон не найден: ' . htmlspecialchars($template);
            return;
        }

        extract($data);

        // сначала собираем содержимое страницы, потом вставляем его в layout
        ob_start();
        require $file;
        $content = ob_get_clean();

        require $this->viewsDir . '/layout.php';
    }
}
