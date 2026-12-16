<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Simple file-based router with clean URLs.
 */
class Router
{
    private array $routes = [];

    public function get(string $path, array|callable $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, array|callable $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    private function add(string $method, string $path, array|callable $handler): void
    {
        $this->routes[] = [
            'method'  => $method,
            'pattern' => $this->toPattern($path),
            'handler' => $handler,
        ];
    }

    private function toPattern(string $path): string
    {
        $path = '/' . trim($path, '/');
        $path = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $path);
        return '#^' . $path . '$#';
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $path = $this->stripBasePath($path);
        $uri  = '/' . trim($path, '/');

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            if (!preg_match($route['pattern'], $uri, $matches)) {
                continue;
            }

            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            $this->call($route['handler'], $params);
            return;
        }

        http_response_code(404);
        View::render('pages/404', ['title' => 'Page not found']);
    }

    /**
     * Remove the folder the app is served from (e.g. /hatimuh when the site
     * lives in an Apache alias) so routes always look like /services.
     */
    private function stripBasePath(string $path): string
    {
        $script = $_SERVER['SCRIPT_NAME'] ?? '';
        if ($script === '') {
            return $path;
        }

        $base = rtrim(str_replace('\\', '/', dirname($script)), '/');
        if ($base === '' || $base === '/') {
            return $path;
        }

        if (str_starts_with($path, $base)) {
            $path = substr($path, strlen($base));
        }

        return $path === '' ? '/' : $path;
    }

    private function call(array|callable $handler, array $params): void
    {
        if (is_callable($handler)) {
            $handler($params);
            return;
        }

        [$class, $method] = $handler;
        $controller = new $class();
        $controller->{$method}($params);
    }
}
