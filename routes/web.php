<?php

use App\Config\Config;
use App\Controllers\UserController;
use App\Middlewares\AuthMiddleware;
use App\Repositories\UserRepository;
use App\Routing\Router;
use App\Services\DatabaseService;
use App\Services\UserService;

$config = Config::getMysqlConfig();
$db = new DatabaseService($config);
$repo = new UserRepository($db->getConnection());
$service = new UserService($repo);
$userController = new UserController($service);

$router = new Router();

$router->add('GET', '/', fn() => print "Welcome to PHP Boilerplate Code!");
$router->add('GET', '/api/users', [$userController, 'index'], [AuthMiddleware::class]);

return $router;