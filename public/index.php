<?php

use App\Config\EnvLoader;

require_once __DIR__ . '/../vendor/autoload.php';

/* read and load .env file */
EnvLoader::load(__DIR__ . '/../.env');

/* move request to router */
$router = require __DIR__ . '/../routes/web.php';
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
