<?php
// Единая точка входа. Здесь только подключение файлов и запуск, разметки нет.

use App\Core\Router;
use App\Core\View;
use App\Controller\HomeController;
use App\Controller\CatalogController;
use App\Controller\ErrorController;
use App\Model\PageData;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;

$root = dirname(__DIR__);

require_once $root . '/src/autoload.php';

$router = new Router($root . '/data/routes.csv');
$view = new View($root . '/views');
$pages = new PageData($root . '/data/pages.json');

// репозитории создаём один раз и отдаём контроллеру
$categoryRepository = new CategoryRepository($root . '/data/categories.json');
$productRepository = new ProductRepository($root . '/data/products.json', $categoryRepository);

// у каждого контроллера свои зависимости, поэтому собираем их вручную
$controllers = [
    'HomeController' => fn() => new HomeController($view, $pages),
    'CatalogController' => fn() => new CatalogController($view, $pages, $productRepository, $categoryRepository),
    'ErrorController' => fn() => new ErrorController($view, $pages),
];

$route = $router->match($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);

// если маршрута нет в routes.csv - показываем 404
if ($route === null) {
    $route = ['ErrorController', 'notFound'];
}

[$controllerName, $action] = $route;

if (!isset($controllers[$controllerName])) {
    $controllerName = 'ErrorController';
    $action = 'notFound';
}

$controller = $controllers[$controllerName]();

if (!method_exists($controller, $action)) {
    $controller = $controllers['ErrorController']();
    $action = 'notFound';
}

$controller->$action();
