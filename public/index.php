<?php
declare(strict_types=1);

/**
 * Front controller — all requests enter here.
 */

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\Router;
use App\Core\View;

$router = new Router();

$routes = require dirname(__DIR__) . '/app/routes.php';
foreach ($routes as $method => $definitions) {
    foreach ($definitions as $path => $handler) {
        $router->{$method}($path, $handler);
    }
}

// Share basic config with every view.
View::share('appName', config('app.name'));
View::share('appTagline', config('app.tagline'));
View::share('contact', config('app.contact'));
View::share('social', config('app.social'));

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$router->dispatch($method, $_SERVER['REQUEST_URI'] ?? '/');
