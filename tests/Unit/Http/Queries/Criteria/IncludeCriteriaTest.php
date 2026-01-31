<?php

namespace Tests\Unit\Http\Queries\Criteria;

use Tests\TestCase;
use App\Http\Queries\Criteria\IncludeCriteria;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class IncludeCriteriaTest extends TestCase
{
    /**
     * Test include loads relations.
     */
    public function test_include_loads_relations(): void
    {
        $query = \Mockery::mock(Builder::class);
        $query->shouldReceive('with')
            ->with(['posts', 'comments'])
            ->once()
            ->andReturnSelf();

        $criteria = new IncludeCriteria(['posts', 'comments']);
        $request = new Request(['include' => 'posts,comments']);

        $result = $criteria->apply($query, $request);

        $this->assertInstanceOf(Builder::class, $result);
    }

    /**
     * Test include filters disallowed relations.
     */
    public function test_include_filters_disallowed_relations(): void
    {
        $query = \Mockery::mock(Builder::class);
        $query->shouldReceive('with')
            ->with(['posts'])
            ->once()
            ->andReturnSelf();

        $criteria = new IncludeCriteria(['posts', 'comments']);
        $request = new Request(['include' => 'posts,secret']);

        $criteria->apply($query, $request);
    }

    /**
     * Test include returns query without loading.
     */
    public function test_include_returns_query_when_empty(): void
    {
        $query = \Mockery::mock(Builder::class);
        $query->shouldReceive('with')->never();

        $criteria = new IncludeCriteria(['posts']);
        $request = new Request(['include' => '']);

        $result = $criteria->apply($query, $request);

        $this->assertInstanceOf(Builder::class, $result);
    }

    /**
     * Test include without parameter returns query.
     */
    public function test_include_without_parameter(): void
    {
        $query = \Mockery::mock(Builder::class);
        $query->shouldReceive('with')->never();

        $criteria = new IncludeCriteria(['posts']);
        $request = new Request([]);

        $result = $criteria->apply($query, $request);

        $this->assertInstanceOf(Builder::class, $result);
    }

    /**
     * Test include with single relation.
     */
    public function test_include_single_relation(): void
    {
        $query = \Mockery::mock(Builder::class);
        $query->shouldReceive('with')
            ->with(['posts'])
            ->once()
            ->andReturnSelf();

        $criteria = new IncludeCriteria(['posts', 'comments']);
        $request = new Request(['include' => 'posts']);

        $criteria->apply($query, $request);
    }
}
