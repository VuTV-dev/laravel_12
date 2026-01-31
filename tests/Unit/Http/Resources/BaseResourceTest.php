<?php

namespace Tests\Unit\Http\Resources;

use Tests\TestCase;
use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;

class TestModel
{
    public function __construct(
        public mixed $id = null,
        public ?string $name = null,
        public ?string $email = null,
    ) {
    }

    public mixed $created_at = null;
    public mixed $updated_at = null;

    public function getKey(): mixed
    {
        return $this->id;
    }
}

class TestResource extends BaseResource
{
    protected function fields(Request $request): array
    {
        return [
            'name' => $this->resource?->name,
            'email' => $this->resource?->email,
        ];
    }
}

class BaseResourceTest extends TestCase
{
    /**
     * Test BaseResource can transform model.
     */
    public function test_base_resource_to_array(): void
    {
        $resource = new TestResource(new TestModel(
            id: 1,
            name: 'John Doe',
            email: 'john@example.com'
        ));

        $result = $resource->resolve(new Request());

        $this->assertIsArray($result);
        $this->assertEquals(1, $result['id']);
        $this->assertEquals('John Doe', $result['name']);
    }

    /**
     * Test BaseResource collection transformation.
     */
    public function test_base_resource_collection(): void
    {
        $items = [
            new TestModel(id: 1, name: 'John'),
            new TestModel(id: 2, name: 'Jane'),
        ];

        $collection = TestResource::collection($items);
        $resolved = $collection->resolve(new Request());

        $this->assertCount(2, $resolved);
        $this->assertSame(1, $resolved[0]['id']);
        $this->assertSame('John', $resolved[0]['name']);
    }

    /**
     * Test BaseResource with empty data.
     */
    public function test_base_resource_with_empty_data(): void
    {
        $resource = new TestResource(new TestModel());
        $result = $resource->resolve(new Request());

        $this->assertIsArray($result);
    }
}
