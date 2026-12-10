<?php

namespace App\Controller;

use App\Core\View;
use App\Model\PageData;

class ErrorController
{
    private View $view;
    private PageData $pages;

    public function __construct(View $view, PageData $pages)
    {
        $this->view = $view;
        $this->pages = $pages;
    }

    public function notFound(): void
    {
        http_response_code(404);

        $this->view->render('error/404', [
            'title' => 'Страница не найдена',
            'storeName' => $this->pages->load()['store_name'],
        ]);
    }
}
