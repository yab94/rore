<?php

namespace Rore\Http;

use Rore\AbstractApplication;
use Rore\AbstractModule;

final class Router extends AbstractApplication
{
    private array $routes = [];
    private array $handlers = [];

    public function __construct(
        array $server,
        readonly array $get,
        readonly array $post,
        readonly array $cookies,
        readonly array $files,
        readonly array $headers,
    ) {
        parent::__construct($server);
    }

    static public function fromGlobals(): static
    {
        return new static(
            $_SERVER,
            $_GET,
            $_POST,
            $_COOKIE,
            $_FILES,
            function_exists('getallheaders') ? getallheaders() : [],
        );
    }

    public function registerModule(AbstractModule $module): void
    {
        foreach($module->getControllers() as $controller) {
            $reflection = new \ReflectionClass($controller);
            foreach ($reflection->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
                $attributes = $method->getAttributes(Route::class);
                foreach ($attributes as $attribute) {
                    $this->addRoute($attribute->newInstance(), $method);
                }
            }
        }
    }

    private function addRoute(Route $route, \ReflectionMethod $method): void
    {
        $routeName = $route->name ?? $this->getDefaultRouteName($method);

        $this->routes[$route->method][$route->path] = $routeName;
        $this->handlers[$routeName] = $method;
    }

    private function getDefaultRouteName(\ReflectionMethod $method): string
    {
        return $method->getDeclaringClass()->getName().'.'.$method->getName();
    }

    public function url(string $routeName, array $params = [], array $queryParams = []): string
    {
        $path = array_search($routeName, $this->routes['GET']) ?? null;

        if (!$path) {
            throw new \InvalidArgumentException("Route '{$routeName}' not found");
        }

        // Replace path parameters with actual values
        foreach ($params as $key => $value) {
            $path = str_replace('{' . $key . '}', (string)$value, $path);
        }

        // Check if there are still unreplaced parameters
        if (preg_match('/\{[^}]+\}/', $path)) {
            throw new \InvalidArgumentException("Missing parameters for route '{$routeName}'");
        }

        // Append query parameters if any
        if (!empty($queryParams)) {
            $path .= '?' . http_build_query($queryParams);
        }

        return $path;
    }

    public function run(): void
    {
        $method = $this->server['REQUEST_METHOD'] ?? 'GET';
        $requestPath = parse_url($this->server['REQUEST_URI'] ?? '/', PHP_URL_PATH);

        foreach($this->routes[$method] ?? [] as $path => $name) {
            if (preg_match('#^' .preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[^/]+)', $path) . '$#', $requestPath, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                $handlerMethod = $this->handlers[$name];
                $controllerClass = $handlerMethod->getDeclaringClass()->getName();
                $controller = new $controllerClass($this);
                echo $handlerMethod->invokeArgs($controller, $params);
                return;
            }
        }

        http_response_code(404);
        echo "404 Not Found";
    }
}