<?php

use App\Core\Request;
use App\Core\Response;
use App\Core\Router;
use App\Core\View;

require_once __DIR__ . '/../vendor/autoload.php';

const APP_NAME = 'PHP Routing Framework';

$request = new Request();

require_once __DIR__ . '/../routes/web.php';
require_once __DIR__ . '/../routes/api.php';

// API routes answer with bare JSON, without the HTML layout.
if ($request->isApi()) {
    Router::setNotFound(function () {
        Response::json(['error' => 'Not Found'], 404);
    });
    Router::dispatch($request);
    return;
}

ob_start();
Router::dispatch($request);
$content = ob_get_clean();

View::render('layouts/app', [
    'appName' => APP_NAME,
    'title' => View::title(),
    'content' => $content,
    'path' => $request->getPath(),
]);
