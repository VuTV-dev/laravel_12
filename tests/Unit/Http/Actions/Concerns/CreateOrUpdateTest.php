<?php

namespace Tests\Unit\Http\Actions\Concerns;

use Tests\TestCase;
use App\Http\Actions\Concerns\CreateOrUpdate;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Mockery;

class CreateOrUpdateTest extends TestCase
{
    protected object $action;

    protected function setUp(): void
    {
        parent::setUp();

        $this->action = new class {
            use CreateOrUpdate;

            public int $transactions = 0;
            public $query;

            protected function transaction(callable $callback)
            {
                $this->transactions++;
                return $callback();
            }

            protected function newQuery()
            {
                return $this->query;
            }

            public function publicCreateOrUpdateBy(array $conditions, array $data): Model
            {
                return $this->createOrUpdateBy($conditions, $data);
            }

            public function publicFindOrFail(int|string $id): Model
            {
                return $this->findOrFail($id);
            }

            public function publicUpdateById(int|string $id, array $data): Model
            {
                return $this->updateById($id, $data);
            }

            public function publicDeleteById(int|string $id): bool
            {
                return $this->deleteById($id);
            }
        };
    }

    /**
     * Test findOrFail method.
     */
    public function test_find_or_fail_throws_when_missing(): void
    {
        $this->expectException(ModelNotFoundException::class);

        $query = Mockery::mock();
        $query->shouldReceive('findOrFail')->with(999)->andThrow(new ModelNotFoundException());
        $this->action->query = $query;

        $this->action->publicFindOrFail(999);
    }

    /**
     * Test delete method removes model.
     */
    public function test_delete_by_id(): void
    {
        $model = Mockery::mock(Model::class);
        $model->shouldReceive('delete')->once()->andReturn(true);

        $query = Mockery::mock();
        $query->shouldReceive('findOrFail')->with(10)->andReturn($model);
        $this->action->query = $query;

        $result = $this->action->publicDeleteById(10);

        $this->assertTrue($result);
        $this->assertSame(1, $this->action->transactions);
    }

    /**
     * Test create method instantiates model.
     */
    public function test_create_or_update_by(): void
    {
        $model = Mockery::mock(Model::class);

        $query = Mockery::mock();
        $query->shouldReceive('updateOrCreate')
            ->with(['id' => 1], ['name' => 'John'])
            ->andReturn($model);
        $this->action->query = $query;

        $result = $this->action->publicCreateOrUpdateBy(['id' => 1], ['name' => 'John']);

        $this->assertSame($model, $result);
        $this->assertSame(1, $this->action->transactions);
    }

    /**
     * Test update method updates model.
     */
    public function test_update_by_id(): void
    {
        $model = Mockery::mock(Model::class);
        $model->shouldReceive('update')->with(['name' => 'Jane'])->once()->andReturn(true);
        $model->shouldReceive('refresh')->once()->andReturn($model);

        $query = Mockery::mock();
        $query->shouldReceive('findOrFail')->with(10)->andReturn($model);
        $this->action->query = $query;

        $result = $this->action->publicUpdateById(10, ['name' => 'Jane']);

        $this->assertSame($model, $result);
        $this->assertSame(1, $this->action->transactions);
    }
}
