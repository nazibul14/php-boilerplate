<?php

use App\Routing\Router;

$router = new Router();

$router->get('/', fn() => print "Welcome to PHP Boilerplate Code!");
//$router->get('/users', [$userController, 'index'], [new AuthMiddleware()]);

return $router;