<?php

namespace Rore\Tests\Http;

use PHPUnit\Framework\TestCase;
use Rore\Http\Router;
use Rore\Http\Route;
use Rore\AbstractModule;
use Rore\Http\AbstractController;

class RouterTest extends TestCase
{
    public function testFromGlobals(): void
    {
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $_SERVER['REQUEST_URI'] = '/';
        $_GET = [];
        $_POST = [];
        $_COOKIE = [];
        $_FILES = [];

        $router = Router::fromGlobals();

        $this->assertInstanceOf(Router::class, $router);
        $this->assertEquals('GET', $router->server['REQUEST_METHOD']);
    }

    public function testRegisterModule(): void
    {
        $router = new Router(
            server: ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/'],
            get: [],
            post: [],
            cookies: [],
            files: [],
            headers: []
        );

        $module = new class extends AbstractModule {
            public function getControllers(): array
            {
                return [TestController::class];
            }

            public function getCommands(): array
            {
                return [];
            }
        };

        $router->registerModule($module);

        // Test that the route is registered by trying to match it
        $this->expectOutputString('home');
        
        $testRouter = new Router(
            server: ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/'],
            get: [],
            post: [],
            cookies: [],
            files: [],
            headers: []
        );
        $testRouter->registerModule($module);
        $testRouter->run();
    }

    public function testUrlGeneration(): void
    {
        $router = new Router(
            server: [],
            get: [],
            post: [],
            cookies: [],
            files: [],
            headers: []
        );

        $module = new class extends AbstractModule {
            public function getControllers(): array
            {
                return [TestController::class];
            }

            public function getCommands(): array
            {
                return [];
            }
        };

        $router->registerModule($module);

        $url = $router->url('home');
        $this->assertEquals('/', $url);
    }

    public function testUrlGenerationWithParameters(): void
    {
        $router = new Router(
            server: [],
            get: [],
            post: [],
            cookies: [],
            files: [],
            headers: []
        );

        $module = new class extends AbstractModule {
            public function getControllers(): array
            {
                return [TestController::class];
            }

            public function getCommands(): array
            {
                return [];
            }
        };

        $router->registerModule($module);

        $url = $router->url('user.show', ['id' => 42]);
        $this->assertEquals('/users/42', $url);
    }

    public function testUrlGenerationWithQueryParams(): void
    {
        $router = new Router(
            server: [],
            get: [],
            post: [],
            cookies: [],
            files: [],
            headers: []
        );

        $module = new class extends AbstractModule {
            public function getControllers(): array
            {
                return [TestController::class];
            }

            public function getCommands(): array
            {
                return [];
            }
        };

        $router->registerModule($module);

        $url = $router->url('home', [], ['page' => 1, 'limit' => 10]);
        $this->assertEquals('/?page=1&limit=10', $url);
    }

    public function test404Response(): void
    {
        $router = new Router(
            server: ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/not-found'],
            get: [],
            post: [],
            cookies: [],
            files: [],
            headers: []
        );

        $this->expectOutputString('404 Not Found');
        $router->run();
    }
}

class TestController extends AbstractController
{
    #[Route(name: 'home', method: 'GET', path: '/')]
    public function index(): string
    {
        return 'home';
    }

    #[Route(name: 'user.show', method: 'GET', path: '/users/{id}')]
    public function show(string $id): string
    {
        return "User $id";
    }
}
