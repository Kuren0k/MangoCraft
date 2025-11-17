<?php
namespace App\Core;

class Router {
    private array $routes = [];

    public function get(string $pattern, callable $handler): self {
        $this->routes[] = ['GET', $this->compile($pattern), $handler];
        return $this;
    }

    public function any(string $pattern, callable $handler): self {
        $this->routes[] = ['ANY', $this->compile($pattern), $handler];
        return $this;
    }

    public function dispatch(): void {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';


        $uri = str_replace('\\', '/', $uri);
        $uri = preg_replace('#/+#', '/', $uri);
        $uri = str_replace(['/index.php', '/public'], '', $uri);
        $uri = '/' . trim($uri, '/');
        if ($uri === '//') $uri = '/';
        if ($uri === '') $uri = '/';

        foreach ($this->routes as [$m, $regex, $handler]) {
            if ($m !== 'ANY' && $m !== $method) continue;

            if (preg_match($regex, $uri, $matches)) {
                array_shift($matches);

                echo call_user_func_array($handler, array_values($matches));
                return;
            }
        }

        http_response_code(404);
        echo "<h2 style='font-family:monospace;color:#00ff00'>404 Not Found — маршрут для <b>'{$uri}'</b> не найден.</h2>";
    }

    private function compile(string $pattern): string {
        $pattern = '/' . trim($pattern, '/');
        $pattern = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $pattern);
        return '#^' . ($pattern === '/' ? '/' : $pattern) . '/?$#';
    }
}
