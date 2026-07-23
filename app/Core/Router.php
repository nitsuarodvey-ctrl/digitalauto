<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Kucuk, bagimliliksiz regex tabanli router.
 * {param} seklindeki parcalar yakalanip controller metoduna sirali argumanlarla iletilir.
 */
final class Router
{
    /** @var array<int, array{method:string, pattern:string, regex:string, handler:mixed, middleware:array<int,string>}> */
    private array $routes = [];

    public function get(string $path, mixed $handler, array $middleware = []): void
    {
        $this->add('GET', $path, $handler, $middleware);
    }

    public function post(string $path, mixed $handler, array $middleware = []): void
    {
        $this->add('POST', $path, $handler, $middleware);
    }

    private function add(string $method, string $path, mixed $handler, array $middleware): void
    {
        $this->routes[] = [
            'method' => $method,
            'pattern' => $path,
            'regex' => $this->toRegex($path),
            'handler' => $handler,
            'middleware' => $middleware,
        ];
    }

    private function toRegex(string $path): string
    {
        // Literal parcalar preg_quote ile kacirilir (orn. "." harfi anlamsizca
        // "herhangi bir karakter" olarak yorumlanmasin), {param} parcalari ise
        // named capture group'a donusturulur.
        $escaped = preg_replace_callback(
            '#\{([a-zA-Z_][a-zA-Z0-9_]*)\}|[^{}]+#',
            static function (array $matches): string {
                if (isset($matches[1])) {
                    return '(?P<' . $matches[1] . '>[^/]+)';
                }

                return preg_quote($matches[0], '#');
            },
            $path
        );

        return '#^' . $escaped . '$#u';
    }

    public function dispatch(Request $request): void
    {
        $uri = rtrim($request->uri, '/');
        if ($uri === '') {
            $uri = '/';
        }

        $allowedForPath = [];

        foreach ($this->routes as $route) {
            if (preg_match($route['regex'], $uri, $matches) === 1) {
                if ($route['method'] !== $request->method) {
                    $allowedForPath[] = $route['method'];
                    continue;
                }

                foreach ($route['middleware'] as $middlewareClass) {
                    /** @var object $middleware */
                    $middleware = new $middlewareClass();
                    if (method_exists($middleware, 'handle') && $middleware->handle() === false) {
                        return;
                    }
                }

                $params = array_filter(
                    $matches,
                    static fn ($key) => !is_int($key),
                    ARRAY_FILTER_USE_KEY
                );

                $this->invoke($route['handler'], $params);

                return;
            }
        }

        if ($allowedForPath !== []) {
            http_response_code(405);
            echo '405 - Method Not Allowed';

            return;
        }

        http_response_code(404);
        $this->renderNotFound();
    }

    /** @param array<string, string> $params */
    private function invoke(mixed $handler, array $params): void
    {
        if (is_array($handler)) {
            [$class, $method] = $handler;
            $controller = new $class();
            $controller->$method(...array_values($params));

            return;
        }

        if (is_callable($handler)) {
            $handler(...array_values($params));
        }
    }

    private function renderNotFound(): void
    {
        $viewPath = BASE_PATH . '/resources/views/frontend/404.php';
        if (is_file($viewPath)) {
            require $viewPath;

            return;
        }

        echo '404 - Sayfa bulunamadi';
    }
}
