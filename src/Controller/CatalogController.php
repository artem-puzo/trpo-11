<?php

class CatalogController
{
    private View $view;
    private PageData $pages;

    public function __construct(View $view, PageData $pages)
    {
        $this->view = $view;
        $this->pages = $pages;
    }

    public function index(): void
    {
        // тестовые товары, настоящая модель и БД будут в следующей работе
        $products = [
            new Product(1, 'Клавиатура механическая', 3500),
            new Product(2, 'Мышь беспроводная', 1290),
            new Product(3, 'Коврик для мыши', 450),
        ];

        $this->view->render('catalog/index', [
            'title' => 'Каталог',
            'products' => $products,
            'storeName' => $this->pages->load()['store_name'],
        ]);
    }
}
