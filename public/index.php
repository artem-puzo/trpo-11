<?php
// Единая точка входа. Здесь только подключение файлов и запуск, разметки нет.

use App\Core\Router;
use App\Core\View;
use App\Controller\HomeController;
use App\Controller\CatalogController;
use App\Controller\CartController;
use App\Controller\CheckoutController;
use App\Controller\ErrorController;
use App\Model\CartService;
use App\Model\PageData;
use App\Repository\CategoryRepository;
use App\Repository\DeliveryMethodRepository;
use App\Repository\OrderRepository;
use App\Repository\ProductRepository;
use App\Service\OrderService;

$root = dirname(__DIR__);

require_once $root . '/src/autoload.php';

// session запускаем один раз здесь, а не в представлениях
session_start();

$router = new Router($root . '/data/routes.csv');
$view = new View($root . '/views');
$pages = new PageData($root . '/data/pages.json');

// репозитории создаём один раз и отдаём контроллеру
$categoryRepository = new CategoryRepository($root . '/data/categories.json');
$productRepository = new ProductRepository($root . '/data/products.json', $categoryRepository);

$deliveryMethods = new DeliveryMethodRepository($root . '/data/delivery_methods.json');
$orderRepository = new OrderRepository($root . '/data/orders.json', $root . '/data/orders_seed.json');
$orderService = new OrderService($orderRepository, $deliveryMethods);

$cart = new CartService($_SESSION, $productRepository);

// flash-сообщение показывается один раз: забираем его из сессии и сразу удаляем
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// эти данные нужны в layout на каждой странице
$view->share([
    'cartCount' => $cart->count(),
    'flash' => $flash,
]);

// у каждого контроллера свои зависимости, поэтому собираем их вручную
$controllers = [
    'HomeController' => fn() => new HomeController($view, $pages),
    'CatalogController' => fn() => new CatalogController($view, $pages, $productRepository, $categoryRepository),
    'CartController' => fn() => new CartController($view, $pages, $cart),
    'CheckoutController' => fn() => new CheckoutController($view, $pages, $cart, $deliveryMethods, $orderService, $orderRepository),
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
