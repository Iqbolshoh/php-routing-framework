<?php

namespace App\Core;

class Request
{
    /**
     * Path of the current request without the query string and trailing slash.
     */
    public function getPath(): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH);

        if (!is_string($path) || $path === '') {
            return '/';
        }

        return rtrim(rawurldecode($path), '/') ?: '/';
    }

    /**
     * HTTP method in upper case. HEAD is answered by GET routes.
     */
    public function getMethod(): string
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

        return $method === 'HEAD' ? 'GET' : $method;
    }

    /**
     * Whether the request targets the JSON API (/api or /api/...).
     */
    public function isApi(): bool
    {
        $path = $this->getPath();

        return $path === '/api' || strncmp($path, '/api/', 5) === 0;
    }

    /**
     * A value from the query string or the POST body.
     */
    public function input(string $key, $default = null)
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }
}
