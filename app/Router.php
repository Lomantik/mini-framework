<?php

namespace App;
use App\Http\Request;

class Router
{
    private array $routes = [];

    public function get(string $path, array $action): void
    {
        $this->routes['GET'][$path] = $action;
    }

    public function post(string $path, array $action): void
    {
        $this->routes['POST'][$path] = $action;
    }

    public function resolve(Request $request): void
    {
        $method = $_SERVER['REQUEST_METHOD'];

        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        if (isset($this->routes[$method][$uri])) {
            $this->callAction($this->routes[$method][$uri], $request);
            return;
        }

        foreach ($this->routes[$method] as $routePath => $action) {
            $pattern = '^' . preg_replace('/\{[a-zA-Z0-9_]+\}/', '([^/]+)', $routePath) . '$';
            $pattern = str_replace('/', '\/', $pattern);

            if (preg_match('/' . $pattern . '/', $uri, $matches)) {
                array_shift($matches);

                $this->callAction($action, $request, $matches);
                return;
            }
        }

        http_response_code(404);
        echo "404 Not Found";
    }

    public function callAction(array $action, Request $request, array $urlParams = []): void
    {
        $controllerClass = $action[0];
        $methodName = $action[1];

        $controller = new $controllerClass();

        $arguments = array_merge([$request], $urlParams);

        echo call_user_func_array([$controller, $methodName], $arguments);
    }
}
