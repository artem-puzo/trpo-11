<?php

namespace App\Controller;

use App\Core\Controller;

class ErrorController extends Controller
{
    public function notFound(): void
    {
        http_response_code(404);
        $this->view->render('error/404', ['title' => 'Страница не найдена']);
    }

    public function methodNotAllowed(): void
    {
        http_response_code(405);
        $this->view->render('error/405', ['title' => 'Метод не поддерживается']);
    }
}
