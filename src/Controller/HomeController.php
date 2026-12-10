<?php

namespace App\Controller;

use App\Core\Controller;
use App\Core\View;
use App\Model\PageData;

class HomeController extends Controller
{
    private PageData $pages;

    public function __construct(View $view, PageData $pages)
    {
        parent::__construct($view);
        $this->pages = $pages;
    }

    public function index(): void
    {
        $page = $this->pages->load();

        $this->view->render('home/index', [
            'title' => 'Главная',
            'page' => $page,
        ]);
    }

    public function about(): void
    {
        $page = $this->pages->load();

        $this->view->render('home/about', [
            'title' => 'О магазине',
            'page' => $page,
        ]);
    }
}
