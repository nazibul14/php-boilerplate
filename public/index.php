<?php

require_once __DIR__ . '/../vendor/autoload.php';

$router = require __DIR__ . '/../routes/web.php';

$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);