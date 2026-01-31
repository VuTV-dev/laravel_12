<?php

namespace App\Exceptions;

use Throwable;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;

class Handler extends ExceptionHandler
{
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->renderable(function (Throwable $e, Request $request) {
            if (! $request->expectsJson()) {
                return null;
            }

            return $this->handleApiException($e);
        });
    }

    protected function handleApiException(Throwable $e)
    {
        return match (true) {
            $e instanceof ValidationException =>
                $this->validationError($e),

            $e instanceof AuthenticationException =>
                $this->errorResponse(401, 'Unauthenticated', $e->getMessage()),

            $e instanceof AuthorizationException =>
                $this->errorResponse(403, 'Forbidden', $e->getMessage()),

            $e instanceof ModelNotFoundException =>
                $this->errorResponse(
                    404,
                    'Not Found',
                    class_basename($e->getModel()) . ' not found'
                ),

            $e instanceof HttpExceptionInterface =>
                $this->errorResponse(
                    $e->getStatusCode(),
                    Response::$statusTexts[$e->getStatusCode()] ?? 'Error',
                    $e->getMessage()
                ),

            default =>
                $this->serverError($e),
        };
    }

    protected function validationError(ValidationException $e)
    {
        return response()->json([
            'success'  => false,
            'code'     => 422,
            'error'    => 'Validation Error',
            'message'  => 'Invalid input data',
            'errors'   => $e->errors(),
            'trace_id' => $this->traceId(),
        ], 422);
    }

    protected function errorResponse(
        int $status,
        string $error,
        ?string $message
    ) {
        return response()->json([
            'success'  => false,
            'code'     => $status,
            'error'    => $error,
            'message'  => $message ?: $error,
            'trace_id' => $this->traceId(),
        ], $status);
    }

    protected function serverError(Throwable $e)
    {
        report($e);

        return response()->json([
            'success'  => false,
            'code'     => 500,
            'error'    => 'Internal Server Error',
            'message'  => config('app.debug')
                ? $e->getMessage()
                : 'Something went wrong',
            'trace_id' => $this->traceId(),
            'debug'    => config('app.debug')
                ? Arr::only([
                    'exception' => get_class($e),
                    'file'      => $e->getFile(),
                    'line'      => $e->getLine(),
                ], ['exception', 'file', 'line'])
                : null,
        ], 500);
    }

    protected function traceId(): ?string
    {
        return app()->bound('request_id')
            ? app('request_id')
            : null;
    }
}
