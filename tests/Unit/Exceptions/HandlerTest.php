<?php

namespace Tests\Unit\Exceptions;

use Tests\TestCase;
use App\Exceptions\Handler;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Models\User;

class HandlerTest extends TestCase
{
    protected Handler $handler;
    protected Request $request;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = new Handler(app());

        // Ensure expectsJson() returns true.
        $this->request = Request::create('/', 'GET', server: ['HTTP_ACCEPT' => 'application/json']);

        // Register renderable callback.
        $this->handler->register();
    }

    /**
     * Test render returns JSON for API.
     */
    public function test_render_returns_json(): void
    {
        $exception = new \Exception('Test error');
        $response = $this->handler->render($this->request, $exception);

        $this->assertEquals(500, $response->status());
        $data = json_decode($response->getContent(), true);
        $this->assertFalse($data['success']);
        $this->assertSame(500, $data['code']);
        $this->assertSame('Internal Server Error', $data['error']);
    }

    /**
     * Test validation exception returns 422.
     */
    public function test_validation_exception_returns_422(): void
    {
        $errors = ['email' => ['Email is required']];
        $exception = ValidationException::withMessages($errors);

        $response = $this->handler->render($this->request, $exception);

        $this->assertEquals(422, $response->status());
        $data = json_decode($response->getContent(), true);
        $this->assertFalse($data['success']);
        $this->assertSame(422, $data['code']);
        $this->assertSame('Validation Error', $data['error']);
        $this->assertSame('Invalid input data', $data['message']);
        $this->assertSame($errors, $data['errors']);
    }

    /**
     * Test authentication exception returns 401.
     */
    public function test_authentication_exception_returns_401(): void
    {
        $exception = new AuthenticationException('Unauthenticated');
        $response = $this->handler->render($this->request, $exception);

        $this->assertEquals(401, $response->status());
        $data = json_decode($response->getContent(), true);
        $this->assertFalse($data['success']);
        $this->assertSame(401, $data['code']);
        $this->assertSame('Unauthenticated', $data['error']);
    }

    /**
     * Test authorization exception returns 403.
     */
    public function test_authorization_exception_returns_403(): void
    {
        $exception = new AuthorizationException('Forbidden');
        $response = $this->handler->render($this->request, $exception);

        $this->assertEquals(403, $response->status());
        $data = json_decode($response->getContent(), true);
        $this->assertFalse($data['success']);
        $this->assertSame(403, $data['code']);
        $this->assertSame('Forbidden', $data['error']);
    }

    /**
     * Test model not found exception returns 404.
     */
    public function test_model_not_found_returns_404(): void
    {
        $exception = new ModelNotFoundException();
        $exception->setModel(User::class, [1]);

        $response = $this->handler->render($this->request, $exception);

        $this->assertEquals(404, $response->status());
        $data = json_decode($response->getContent(), true);
        $this->assertFalse($data['success']);
        $this->assertSame(404, $data['code']);
        $this->assertSame('Not Found', $data['error']);
    }

    /**
     * Test response always has success and message.
     */
    public function test_response_structure(): void
    {
        $exception = new \Exception('Test');
        $response = $this->handler->render($this->request, $exception);

        $data = json_decode($response->getContent(), true);
        $this->assertArrayHasKey('success', $data);
        $this->assertArrayHasKey('code', $data);
        $this->assertArrayHasKey('error', $data);
        $this->assertArrayHasKey('message', $data);
        $this->assertArrayHasKey('trace_id', $data);
    }
}
