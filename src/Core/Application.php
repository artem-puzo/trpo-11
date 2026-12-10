<?php

namespace App\Core;

use App\Controller\CartController;
use App\Controller\CatalogController;
use App\Controller\CheckoutController;
use App\Controller\ErrorController;
use App\Controller\HomeController;
use App\Model\CartService;
use App\Model\PageData;
use App\Repository\CategoryRepository;
use App\Repository\DeliveryMethodRepository;
use App\Repository\OrderRepository;
use App\Repository\ProductRepository;
use App\Service\OrderService;
use Throwable;

class Application
{
    private string $root;
    private bool $debug;
    private Router $router;
    private View $view;
    private array $controllers = [];

    public function __construct(string $root, bool $debug)
    {
        $this->root = $root;
        $this->debug = $debug;
    }

    public function run(): void
    {
        try {
            $this->boot();
            $this->dispatch();
        } catch (Throwable $e) {
            $this->handleException($e);
        }
    }

    private function boot(): void
    {
        $data = $this->root . '/data';

        $pages = new PageData($data . '/pages.json');
        $categories = new CategoryRepository($data . '/categories.json');
        $products = new ProductRepository($data . '/products.json', $categories);
        $deliveryMethods = new DeliveryMethodRepository($data . '/delivery_methods.json');
        $orders = new OrderRepository($data . '/orders.json', $data . '/orders_seed.json');
        $orderService = new OrderService($orders, $deliveryMethods);
        $cart = new CartService($_SESSION, $products);

        $this->router = new Router($data . '/routes.csv');
        $this->view = new View($this->root . '/views');

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view->share([
            'storeName' => $pages->load()['store_name'],
            'cartCount' => $cart->count(),
            'flash' => $flash,
        ]);

        $view = $this->view;
        $this->controllers = [
            'HomeController' => fn() => new HomeController($view, $pages),
            'CatalogController' => fn() => new CatalogController($view, $products, $categories),
            'CartController' => fn() => new CartController($view, $cart),
            'CheckoutController' => fn() => new CheckoutController($view, $cart, $deliveryMethods, $orderService, $orders),
            'ErrorController' => fn() => new ErrorController($view),
        ];
    }

    private function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = $_SERVER['REQUEST_URI'];

        $route = $this->router->match($method, $uri);

        if ($route === null) {
            $allowed = $this->router->allowedMethods($uri);
            if ($allowed !== []) {
                header('Allow: ' . implode(', ', $allowed));
                $route = ['ErrorController', 'methodNotAllowed'];
            } else {
                $route = ['ErrorController', 'notFound'];
            }
        }

        [$controllerName, $action] = $route;

        if (!isset($this->controllers[$controllerName])) {
            $route = ['ErrorController', 'notFound'];
            [$controllerName, $action] = $route;
        }

        $controller = $this->controllers[$controllerName]();

        if (!method_exists($controller, $action)) {
            $controller = $this->controllers['ErrorController']();
            $action = 'notFound';
        }

        $controller->$action();
    }

    private function handleException(Throwable $e): void
    {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        error_log($e::class . ': ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());

        http_response_code(500);

        $viewsDir = $this->root . '/views';
        $title = 'Ошибка сервера';
        $message = $this->debug ? $e::class . ': ' . $e->getMessage() . ' (' . basename($e->getFile()) . ':' . $e->getLine() . ')' : null;
        $storeName = 'Магазин';
        $cartCount = 0;
        $flash = null;

        ob_start();
        require $viewsDir . '/error/500.php';
        $content = ob_get_clean();
        require $viewsDir . '/layout.php';
    }
}
