<?php

namespace Tests\Unit\Http\Queries\Criteria;

use Tests\TestCase;
use App\Http\Queries\Criteria\FilterCriteria;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class FilterCriteriaTest extends TestCase
{
    /**
     * Test filter applies where clause.
     */
    public function test_filter_applies_where_clause(): void
    {
        $query = \Mockery::mock(Builder::class);
        $query->shouldReceive('where')
            ->with('name', 'like', '%John%')
            ->once()
            ->andReturnSelf();

        $criteria = new FilterCriteria(['name']);
        $request = new Request(['filter' => ['name' => 'John']]);

        $result = $criteria->apply($query, $request);

        $this->assertInstanceOf(Builder::class, $result);
    }

    /**
     * Test filter skips disallowed fields.
     */
    public function test_filter_skips_disallowed_fields(): void
    {
        $query = \Mockery::mock(Builder::class);
        $query->shouldReceive('where')->never();

        $criteria = new FilterCriteria(['name']);
        $request = new Request(['filter' => ['password' => 'secret']]);

        $criteria->apply($query, $request);
    }

    /**
     * Test filter with callable handler.
     */
    public function test_filter_with_callable_handler(): void
    {
        $query = \Mockery::mock(Builder::class);
        $called = false;

        $handler = function ($q, $value) use (&$called) {
            $called = true;
        };

        $criteria = new FilterCriteria(['age' => $handler]);
        $request = new Request(['filter' => ['age' => 18]]);

        $criteria->apply($query, $request);

        $this->assertTrue($called);
    }

    /**
     * Test filter returns builder instance.
     */
    public function test_filter_returns_builder(): void
    {
        $query = \Mockery::mock(Builder::class)
            ->shouldReceive('where')
            ->andReturnSelf()
            ->getMock();

        $criteria = new FilterCriteria(['name']);
        $request = new Request(['filter' => ['name' => 'John']]);

        $result = $criteria->apply($query, $request);

        $this->assertInstanceOf(Builder::class, $result);
    }

    /**
     * Tuple syntax: [['name', 'like']]
     */
    public function test_filter_supports_tuple_syntax_like(): void
    {
        $query = \Mockery::mock(Builder::class);
        $query->shouldReceive('where')
            ->with('name', 'like', '%John%')
            ->once()
            ->andReturnSelf();

        $criteria = new FilterCriteria([
            ['name', 'like'],
        ]);
        $request = new Request(['filter' => ['name' => 'John']]);

        $criteria->apply($query, $request);
    }

    /**
     * Tuple syntax with operator: [['status', '=']]
     */
    public function test_filter_supports_tuple_operator_equals(): void
    {
        $query = \Mockery::mock(Builder::class);
        $query->shouldReceive('where')
            ->with('status', '=', 1)
            ->once()
            ->andReturnSelf();

        $criteria = new FilterCriteria([
            ['status', '='],
        ]);
        $request = new Request(['filter' => ['status' => 1]]);

        $criteria->apply($query, $request);
    }
}
