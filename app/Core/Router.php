<?php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    public function post(string $path, $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    public function delete(string $path, $handler): void
    {
        $this->addRoute('DELETE', $path, $handler);
    }

    private function addRoute(string $method, string $path, $handler): void
    {
        // Masalan: /vehicles/{id} -> #^/vehicles/(?P<id>[^/]+)$#
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[^/]+)', $path);
        $pattern = '#^' . ($pattern === '/' ? '/' : rtrim($pattern, '/')) . '$#';

        $this->routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'handler' => $handler
        ];
    }

    public function dispatch(Request $request): void
    {
        $method = $request->method();
        // POST orqali _method spoofing (PUT, DELETE)
        if ($method === 'POST' && $request->post('_method')) {
            $method = strtoupper($request->post('_method'));
        }

        $path = $request->path();
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && preg_match($route['pattern'], $path, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                $handler = $route['handler'];

                if (is_array($handler)) {
                    [$class, $action] = $handler;
                    $controller = new $class();
                    call_user_func_array([$controller, $action], array_merge([$request], array_values($params)));
                    return;
                }

                if (is_callable($handler)) {
                    call_user_func_array($handler, array_merge([$request], array_values($params)));
                    return;
                }
            }
        }

        // 404 xatosi
        http_response_code(404);
        if ($request->isAjax()) {
            Response::json(['error' => 'Sahifa topilmadi (404)'], 404);
        } else {
            View::render('404', ['title' => 'Sahifa topilmadi']);
        }
    }
}
