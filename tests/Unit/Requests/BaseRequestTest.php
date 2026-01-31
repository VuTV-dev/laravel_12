<?php

namespace Tests\Unit\Requests;

use Tests\TestCase;
use App\Http\Requests\BaseRequest;

class BaseRequestTest extends TestCase
{
    private function makeRequest(): BaseRequest
    {
        return new class extends BaseRequest {
            public function publicNormalizeInput(array $data): array
            {
                return $this->normalizeInput($data);
            }
        };
    }

    /**
     * Test that BaseRequest normalizes input by trimming strings.
     */
    public function test_normalize_input_trims_strings(): void
    {
        $request = $this->makeRequest();
        $data = [
            'name' => '  John Doe  ',
            'email' => '  test@example.com  ',
            'age' => 25,
        ];

        $normalized = $request->publicNormalizeInput($data);

        $this->assertEquals('John Doe', $normalized['name']);
        $this->assertEquals('test@example.com', $normalized['email']);
        $this->assertEquals(25, $normalized['age']);
    }

    /**
     * Test that BaseRequest converts empty strings to null.
     */
    public function test_normalize_input_converts_empty_strings_to_null(): void
    {
        $request = $this->makeRequest();
        $data = [
            'name' => '',
            'email' => '  ',
            'description' => null,
        ];

        $normalized = $request->publicNormalizeInput($data);

        $this->assertNull($normalized['name']);
        $this->assertNull($normalized['email']);
        $this->assertNull($normalized['description']);
    }

    /**
     * Test that BaseRequest handles nested arrays.
     */
    public function test_normalize_input_handles_nested_arrays(): void
    {
        $request = $this->makeRequest();
        $data = [
            'user' => [
                'name' => '  John  ',
                'email' => '',
            ],
        ];

        $normalized = $request->publicNormalizeInput($data);

        $this->assertEquals('John', $normalized['user']['name']);
        $this->assertNull($normalized['user']['email']);
    }

    /**
     * Test default validation messages.
     */
    public function test_default_validation_messages(): void
    {
        $request = new BaseRequest();
        $messages = $request->messages();

        $this->assertArrayHasKey('required', $messages);
        $this->assertArrayHasKey('email', $messages);
        $this->assertArrayHasKey('unique', $messages);
    }
}
