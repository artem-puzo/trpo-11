<?php

use App\Core\Application;

$root = dirname(__DIR__);

require_once $root . '/src/autoload.php';
require_once $root . '/src/helpers.php';

session_start();

$debug = getenv('APP_DEBUG') !== '0';

(new Application($root, $debug))->run();
