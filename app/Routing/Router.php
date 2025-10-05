<?php

namespace App\Routing;

class Router
{

    private array $routes = [];

    public function add($method, $path, $handler, $middlewares = [])
    {
        $this->routes[] = [
          'method'      => $method,
          'path'        => $path,
          'handler'     => $handler,
          'middlewares' => $middlewares,
        ];
    }

    public function dispatch(Request $request)
    {
        $response = new Response();
        $requestPath = rtrim($request->getPath(), '/');
        if ($requestPath === '') $requestPath = '/';
        $requestMethod = $request->getMethod();

        foreach ($this->routes as $route) {
            $routePath = rtrim($route['path'], '/');
            if ($routePath === '') $routePath = '/';

            if ($route['method'] === $requestMethod && $routePath === $requestPath) {

                /** Run middlewares */
                foreach ($route['middlewares'] as $middleware) {
                    $instance = new $middleware();
                    $instance->handle($request);
                }

                /** Handle Closure or Controller call */
                $handler = $route['handler'];

                if (is_callable($handler)) {
                    return $handler($request, $response);
                }

                if (is_array($handler) && count($handler) === 2) {
                    [$controller, $method] = $handler;
                    if (is_string($controller) && class_exists($controller)) {
                        $controller = new $controller();
                    }
                    if (method_exists($controller, $method)) {
                        return $controller->$method($request, $response);
                    }
                }

                throw new \Exception("Invalid route handler");
            }
        }

        $response->setStatus(404)->json(['error' => 'Route not found']);
    }

}