<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Router tối giản: so khớp method + đường dẫn, hỗ trợ tham số dạng {id}.
 * Route cụ thể được khai báo trong routes/web.php.
 */
final class Router
{
    /** @var array<int, array{method:string, pattern:string, regex:string, handler:callable|array, middleware:array}> */
    private array $routes = [];

    private string $prefix = '';

    private array $middleware = [];

    public function get(string $pattern, callable|array $handler): void
    {
        $this->add('GET', $pattern, $handler);
    }

    public function post(string $pattern, callable|array $handler): void
    {
        $this->add('POST', $pattern, $handler);
    }

    /**
     * Nhóm route dưới một tiền tố (vd: /admin) và áp middleware chung.
     */
    public function group(string $prefix, array $middleware, callable $routes): void
    {
        $previousPrefix = $this->prefix;
        $previousMiddleware = $this->middleware;

        $this->prefix = $previousPrefix . $prefix;
        $this->middleware = array_merge($previousMiddleware, $middleware);

        $routes($this);

        $this->prefix = $previousPrefix;
        $this->middleware = $previousMiddleware;
    }

    private function add(string $method, string $pattern, callable|array $handler): void
    {
        $full = $this->prefix . $pattern;

        $regex = preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $full);
        $regex = '#^' . rtrim($regex, '/') . '/?$#';

        $this->routes[] = [
            'method'     => $method,
            'pattern'    => $full,
            'regex'      => $regex,
            'handler'    => $handler,
            'middleware' => $this->middleware,
        ];
    }

    /**
     * Tìm route khớp và gọi handler. Trả về false nếu không khớp.
     */
    public function dispatch(string $method, string $path): bool
    {
        $path = '/' . trim($path, '/');

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            if (!preg_match($route['regex'], $path, $matches)) {
                continue;
            }

            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

            // Chạy middleware: mỗi middleware trả false để dừng request.
            foreach ($route['middleware'] as $middleware) {
                if ($middleware() === false) {
                    return true;
                }
            }

            $handler = $route['handler'];

            if (is_array($handler)) {
                [$class, $action] = $handler;
                (new $class())->{$action}(...array_values($params));

                return true;
            }

            $handler(...array_values($params));

            return true;
        }

        return false;
    }
}
