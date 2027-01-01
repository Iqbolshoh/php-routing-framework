<?php

namespace App\Core;

class Router
{
    /** @var array<string, array<string, callable>> */
    protected static $routes = [];

    /** @var callable|null */
    protected static $notFoundHandler = null;

    public static function add(string $method, string $route, callable $callback): void
    {
        $method = strtoupper($method);
        $route = rtrim($route, '/') ?: '/';
        self::$routes[$method][$route] = $callback;
    }

    public static function get(string $route, callable $callback): void
    {
        self::add('GET', $route, $callback);
    }

    public static function post(string $route, callable $callback): void
    {
        self::add('POST', $route, $callback);
    }

    public static function put(string $route, callable $callback): void
    {
        self::add('PUT', $route, $callback);
    }

    public static function delete(string $route, callable $callback): void
    {
        self::add('DELETE', $route, $callback);
    }

    /**
     * Replace the default 404 handler (the errors/404 view).
     */
    public static function setNotFound(callable $handler): void
    {
        self::$notFoundHandler = $handler;
    }

    /**
     * Forget every route and the custom 404 handler (used by the tests).
     */
    public static function reset(): void
    {
        self::$routes = [];
        self::$notFoundHandler = null;
    }

    /**
     * Run the callback registered for the request's method and path.
     * Returns false when no route matched and the 404 handler ran.
     */
    public static function dispatch(Request $request): bool
    {
        $method = $request->getMethod();
        $path = $request->getPath();

        if (isset(self::$routes[$method][$path])) {
            call_user_func(self::$routes[$method][$path], $request);
            return true;
        }

        Response::setStatusCode(404);

        if (self::$notFoundHandler !== null) {
            call_user_func(self::$notFoundHandler, $request);
        } else {
            View::render('errors/404');
        }

        return false;
    }
}
