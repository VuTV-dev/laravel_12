<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BaseMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $this->before($request);

            $response = $next($request);

            return $this->after($request, $response);
        } catch (\Throwable $e) {
            return $this->handleException($e, $request);
        }
    }

    protected function before(Request $request): void {}
    protected function after(Request $request, Response $response): Response
    {
        return $response;
    }

    protected function handleException(\Throwable $e, Request $request): Response
    {
        throw $e;
    }
}
