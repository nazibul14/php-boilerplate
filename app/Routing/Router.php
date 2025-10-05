<?php

namespace App\Routing;

class Router
{

    private array $routes = [];

    /**
     * @param string   $path
     * @param callable $action
     * @param array    $middlewares
     *
     * @return void
     */
    public function get(
      string $path,
      callable $action,
      array $middlewares = []
    ) {
        $this->routes['GET'][$path] = [
          'action'      => $action,
          'middlewares' => $middlewares,
        ];
    }

    /**
     * @param string   $path
     * @param callable $action
     * @param array    $middlewares
     *
     * @return void
     */
    public function post(
      string $path,
      callable $action,
      array $middlewares = []
    ) {
        $this->routes['POST'][$path] = [
          'action'      => $action,
          'middlewares' => $middlewares,
        ];
    }

    /**
     * @param string $uri
     * @param string $method
     *
     * @return void
     */
    public function dispatch(string $uri, string $method)
    {
        $path = parse_url($uri, PHP_URL_PATH);

        if (!isset($this->routes[$method][$path])) {
            http_response_code(404);
            echo json_encode(['error' => 'Route not found']);
            return;
        }

        $route = $this->routes[$method][$path];

        foreach ($route['middlewares'] as $middleware) {
            $middleware->handle();
        }

        call_user_func($route['action']);
    }

}