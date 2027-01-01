<?php

use App\Core\Request;
use App\Core\Router;
use App\Core\View;

Router::get('/', function () {
    View::title('Home');
    View::render('home', [
        'routes' => [
            ['GET', '/', 'this page'],
            ['GET', '/about', 'plain view'],
            ['GET', '/user/profile', 'view with data'],
            ['GET', '/user/profile/edit', 'nested path'],
            ['POST', '/submit', 'form handler'],
            ['GET', '/api/users', 'JSON, no layout'],
        ],
    ]);
});

Router::get('/about', function () {
    View::title('About');
    View::render('about');
});

Router::get('/user/profile', function () {
    View::title('User Profile');
    View::render('profile', [
        'name' => 'Iqbolshoh Ilhomjonov',
        'role' => 'Full stack developer',
    ]);
});

Router::get('/user/profile/edit', function () {
    View::title('Edit Profile');
    View::render('profile-edit');
});

Router::post('/submit', function (Request $request) {
    View::title('Form Submitted');
    View::render('submitted', [
        'name' => trim((string) $request->input('name', '')),
    ]);
});
