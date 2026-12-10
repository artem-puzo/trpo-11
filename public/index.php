<?php
// Единая точка входа. Здесь только подключение файлов и запуск, разметки нет.

$root = dirname(__DIR__);

require_once $root . '/src/Core/Router.php';
require_once $root . '/src/Core/View.php';
require_once $root . '/src/Model/Product.php';
require_once $root . '/src/Model/PageData.php';
require_once $root . '/src/Controller/HomeController.php';
require_once $root . '/src/Controller/CatalogController.php';
require_once $root . '/src/Controller/ErrorController.php';

$router = new Router($root . '/data/routes.csv');
$view = new View($root . '/views');
$pages = new PageData($root . '/data/pages.json');

$route = $router->match($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);

// если маршрута нет в routes.csv - показываем 404
if ($route === null) {
    $route = ['ErrorController', 'notFound'];
}

[$controllerName, $action] = $route;

if (!class_exists($controllerName) || !method_exists($controllerName, $action)) {
    $controllerName = 'ErrorController';
    $action = 'notFound';
}

$controller = new $controllerName($view, $pages);
$controller->$action();
