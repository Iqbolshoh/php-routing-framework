<?php

namespace App\Core;

class Response
{
    /**
     * Set the HTTP status code (ignored once output has started, e.g. in the CLI tests).
     */
    public static function setStatusCode(int $code): void
    {
        if (!headers_sent()) {
            http_response_code($code);
        }
    }

    public static function send(string $content): void
    {
        echo $content;
    }

    /**
     * Send a JSON body with the matching Content-Type header.
     */
    public static function json($data, int $status = 200): void
    {
        self::setStatusCode($status);

        if (!headers_sent()) {
            header('Content-Type: application/json; charset=utf-8');
        }

        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /**
     * Send a redirect to the given URL.
     */
    public static function redirect(string $url, int $status = 302): void
    {
        self::setStatusCode($status);

        if (!headers_sent()) {
            header('Location: ' . $url);
        }
    }
}
