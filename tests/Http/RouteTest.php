<?php

namespace Rore\Tests\Http;

use PHPUnit\Framework\TestCase;
use Rore\Http\Route;

class RouteTest extends TestCase
{
    public function testRouteCreation(): void
    {
        $route = new Route(
            name: 'home',
            method: 'GET',
            path: '/'
        );

        $this->assertEquals('home', $route->name);
        $this->assertEquals('GET', $route->method);
        $this->assertEquals('/', $route->path);
    }

    public function testRouteWithParameters(): void
    {
        $route = new Route(
            name: 'user.show',
            method: 'GET',
            path: '/users/{id}'
        );

        $this->assertEquals('user.show', $route->name);
        $this->assertEquals('GET', $route->method);
        $this->assertEquals('/users/{id}', $route->path);
    }

    public function testRouteIsAttribute(): void
    {
        $reflection = new \ReflectionClass(Route::class);
        $attributes = $reflection->getAttributes();

        $this->assertCount(1, $attributes);
        $this->assertEquals(\Attribute::class, $attributes[0]->getName());
    }
}
