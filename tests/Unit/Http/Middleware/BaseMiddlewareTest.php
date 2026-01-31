<?php

namespace Tests\Unit\Http\Middleware;

use Tests\TestCase;
use App\Http\Middleware\BaseMiddleware;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BaseMiddlewareTest extends TestCase
{
    protected BaseMiddleware $middleware;

    protected function setUp(): void
    {
        parent::setUp();
        $this->middleware = new BaseMiddleware();
    }

    /**
     * Test middleware passes request to next.
     */
    public function test_middleware_passes_request_to_next(): void
    {
        $request = new Request();
        $next = function ($request) {
            return new Response('Next middleware', 200);
        };

        $response = $this->middleware->handle($request, $next);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals('Next middleware', $response->getContent());
    }

    /**
     * Test middleware preserves request data.
     */
    public function test_middleware_preserves_request_data(): void
    {
        $request = new Request([], [], [], [], [], [], json_encode(['test' => 'data']));
        $request->headers->set('Content-Type', 'application/json');

        $next = function ($request) {
            return new Response($request->getContent(), 200);
        };

        $response = $this->middleware->handle($request, $next);

        $this->assertStringContainsString('test', $response->getContent());
    }
}
