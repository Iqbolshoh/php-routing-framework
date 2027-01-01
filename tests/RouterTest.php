<?php

use App\Core\Request;
use App\Core\Router;
use App\Core\View;
use PHPUnit\Framework\TestCase;

class RouterTest extends TestCase
{
    protected function setUp(): void
    {
        Router::reset();
        $_GET = $_POST = [];
    }

    private function request(string $method, string $uri): Request
    {
        $_SERVER['REQUEST_METHOD'] = $method;
        $_SERVER['REQUEST_URI'] = $uri;

        return new Request();
    }

    public function testGetRouteRunsItsCallback(): void
    {
        Router::get('/test', function () {
            echo 'test';
        });

        $this->expectOutputString('test');
        $this->assertTrue(Router::dispatch($this->request('GET', '/test')));
    }

    public function testTrailingSlashAndQueryStringAreIgnored(): void
    {
        Router::get('/user/profile', function () {
            echo 'profile';
        });

        $this->expectOutputString('profile');
        Router::dispatch($this->request('GET', '/user/profile/?tab=1'));
    }

    public function testMethodsAreKeptApart(): void
    {
        Router::get('/submit', function () {
            echo 'get';
        });
        Router::post('/submit', function () {
            echo 'post';
        });
        Router::put('/submit', function () {
            echo 'put';
        });
        Router::delete('/submit', function () {
            echo 'delete';
        });

        $this->expectOutputString('postputdelete');
        Router::dispatch($this->request('POST', '/submit'));
        Router::dispatch($this->request('PUT', '/submit'));
        Router::dispatch($this->request('DELETE', '/submit'));
    }

    public function testHeadIsAnsweredByGetRoute(): void
    {
        Router::get('/', function () {
            echo 'home';
        });

        $this->expectOutputString('home');
        Router::dispatch($this->request('HEAD', '/'));
    }

    public function testCallbackReceivesTheRequest(): void
    {
        $_POST['name'] = 'Ali';
        Router::post('/submit', function (Request $request) {
            echo $request->input('name');
        });

        $this->expectOutputString('Ali');
        Router::dispatch($this->request('POST', '/submit'));
    }

    public function testUnknownRouteRendersThe404View(): void
    {
        ob_start();
        $matched = Router::dispatch($this->request('GET', '/non-existent-route'));
        $output = ob_get_clean();

        $this->assertFalse($matched);
        $this->assertStringContainsString('Page not found', $output);
        $this->assertSame('Page Not Found', View::title());
    }

    public function testCustomNotFoundHandler(): void
    {
        Router::setNotFound(function () {
            echo 'custom 404';
        });

        $this->expectOutputString('custom 404');
        Router::dispatch($this->request('GET', '/missing'));
    }

    public function testApiPathsAreDetected(): void
    {
        $this->assertTrue($this->request('GET', '/api/users')->isApi());
        $this->assertTrue($this->request('GET', '/api')->isApi());
        $this->assertFalse($this->request('GET', '/apidocs')->isApi());
    }
}
