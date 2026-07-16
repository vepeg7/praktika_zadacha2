<?php
session_start();
require __DIR__ . '/vendor/autoload.php';

use App\Core\Router;

$route = trim($_GET['route'] ?? '', '/');

if ($route == '') {
    require __DIR__ . '/app/Views/home.php';
    exit;
}

if ($route == 'reset') {
    require __DIR__ . '/app/Views/reset.php';
    exit;
}

$router = new Router();

$router->add('POST', 'api/auth/signin', 'Auth@login');
$router->add('POST', 'api/auth/signup', 'Auth@register');
$router->add('POST', 'api/auth/forgot', 'Auth@forgot');
$router->add('POST', 'api/auth/reset', 'Auth@reset');
$router->add('GET', 'api/auth/check', 'Auth@check');
$router->add('GET', 'api/auth/logout', 'Auth@logout');

$router->add('POST', 'api/booking', 'Form@booking');
$router->add('POST', 'api/contact', 'Form@contact');

$router->add('GET', 'api/static/{section}', 'Content@staticBlock');
$router->add('GET', 'api/specialities', 'Content@specialities');
$router->add('GET', 'api/menu', 'Content@menu');
$router->add('GET', 'api/menu/{category}', 'Content@menuByCategory');

$router->run($_SERVER['REQUEST_METHOD'], $route);
