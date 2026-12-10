<?php

namespace App\Controller;

use App\Core\View;
use App\Model\PageData;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;
use RuntimeException;

class CatalogController
{
    private const SORTS = [
        'name' => 'По названию',
        'price' => 'Сначала дешёвые',
        'price_desc' => 'Сначала дорогие',
    ];

    private View $view;
    private PageData $pages;
    private ProductRepository $products;
    private CategoryRepository $categories;

    public function __construct(View $view, PageData $pages, ProductRepository $products, CategoryRepository $categories)
    {
        $this->view = $view;
        $this->pages = $pages;
        $this->products = $products;
        $this->categories = $categories;
    }

    public function index(): void
    {
        $categoryId = $this->readCategoryId();
        $sort = $_GET['sort'] ?? 'name';
        if (!isset(self::SORTS[$sort])) {
            $sort = 'name';
        }

        $items = [];
        $categoryList = [];
        $error = null;

        try {
            $items = $this->products->findAll($categoryId, $sort);
            $categoryList = $this->categories->all();
        } catch (RuntimeException $e) {
            http_response_code(500);
            $error = $e->getMessage();
        }

        $categoryLinks = [['name' => 'Все', 'url' => $this->url(null, $sort), 'active' => $categoryId === null]];
        foreach ($categoryList as $category) {
            $categoryLinks[] = [
                'name' => $category->name,
                'url' => $this->url($category->id, $sort),
                'active' => $categoryId === $category->id,
            ];
        }

        $sortLinks = [];
        foreach (self::SORTS as $key => $label) {
            $sortLinks[] = ['name' => $label, 'url' => $this->url($categoryId, $key), 'active' => $sort === $key];
        }

        $this->view->render('catalog/index', [
            'title' => 'Каталог',
            'storeName' => $this->pages->load()['store_name'],
            'products' => $items,
            'categoryLinks' => $categoryLinks,
            'sortLinks' => $sortLinks,
            'error' => $error,
            'backUrl' => $_SERVER['REQUEST_URI'],
        ]);
    }

    public function show(): void
    {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        $product = null;
        $error = null;

        try {
            if ($id !== false && $id !== null) {
                $product = $this->products->find($id);
            }
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }

        $storeName = $this->pages->load()['store_name'];

        if ($product === null) {
            http_response_code($error === null ? 404 : 500);
            $this->view->render('catalog/not-found', [
                'title' => 'Товар не найден',
                'storeName' => $storeName,
                'error' => $error,
            ]);
            return;
        }

        $this->view->render('catalog/show', [
            'title' => $product->name,
            'storeName' => $storeName,
            'product' => $product,
            'backUrl' => $_SERVER['REQUEST_URI'],
        ]);
    }

    private function readCategoryId(): ?int
    {
        if (!isset($_GET['category']) || $_GET['category'] === '') {
            return null;
        }

        $id = filter_var($_GET['category'], FILTER_VALIDATE_INT);

        return $id === false ? null : $id;
    }

    private function url(?int $categoryId, string $sort): string
    {
        $params = ['sort' => $sort];
        if ($categoryId !== null) {
            $params['category'] = $categoryId;
        }

        return '/catalog?' . http_build_query($params);
    }
}
