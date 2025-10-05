<?php

namespace App\Routing;

class Request
{

    public function getMethod()
    {
        return $_SERVER['REQUEST_METHOD'];
    }

    public function getPath()
    {
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        return rtrim($path, '/');
    }

    public function getBody()
    {
        return json_decode(file_get_contents('php://input'), true);
    }

    public function header($key)
    {
        $headers = getallheaders();
        return $headers[$key] ?? null;
    }

}