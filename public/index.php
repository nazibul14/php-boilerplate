<?php

use App\Config\EnvLoader;
use App\Routing\Request;

require_once __DIR__ . '/../vendor/autoload.php';

/** read and load .env file */
EnvLoader::load(__DIR__ . '/../.env');

/** move request to router */
$request = new Request();
$router = require __DIR__ . '/../routes/web.php';
$router->dispatch($request);
