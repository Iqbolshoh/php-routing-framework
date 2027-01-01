<?php

use App\Core\Response;
use App\Core\Router;

Router::get('/api/users', function () {
    Response::json(['users' => []]);
});

// Add more API routes here
