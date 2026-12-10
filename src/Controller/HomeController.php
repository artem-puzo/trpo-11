<?php

namespace App\Controller;

use App\Core\View;
use App\Model\PageData;

class HomeController
{
    private View $view;
    private PageData $pages;

    // зависимости передаём снаружи (из index.php)
    public function __construct(View $view, PageData $pages)
    {
        $this->view = $view;
        $this->pages = $pages;
    }

    public function index(): void
    {
        $page = $this->pages->load();

        $this->view->render('home/index', [
            'title' => 'Главная',
            'page' => $page,
            'storeName' => $page['store_name'],
        ]);
    }

    public function about(): void
    {
        $page = $this->pages->load();

        $this->view->render('home/about', [
            'title' => 'О магазине',
            'page' => $page,
            'storeName' => $page['store_name'],
        ]);
    }
}
