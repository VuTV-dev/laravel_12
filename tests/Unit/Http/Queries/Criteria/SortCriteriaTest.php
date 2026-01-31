<?php

namespace Tests\Unit\Http\Queries\Criteria;

use Tests\TestCase;
use App\Http\Queries\Criteria\SortCriteria;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class SortCriteriaTest extends TestCase
{
    /**
     * Test sort ascending.
     */
    public function test_sort_ascending(): void
    {
        $query = \Mockery::mock(Builder::class);
        $query->shouldReceive('orderBy')
            ->with('name', 'asc')
            ->once()
            ->andReturnSelf();

        $criteria = new SortCriteria(['name']);
        $request = new Request(['sort' => 'name']);

        $result = $criteria->apply($query, $request);

        $this->assertInstanceOf(Builder::class, $result);
    }

    /**
     * Test sort descending with minus prefix.
     */
    public function test_sort_descending(): void
    {
        $query = \Mockery::mock(Builder::class);
        $query->shouldReceive('orderBy')
            ->with('name', 'desc')
            ->once()
            ->andReturnSelf();

        $criteria = new SortCriteria(['name']);
        $request = new Request(['sort' => '-name']);

        $result = $criteria->apply($query, $request);

        $this->assertInstanceOf(Builder::class, $result);
    }

    /**
     * Test sort skips disallowed fields.
     */
    public function test_sort_skips_disallowed_fields(): void
    {
        $query = \Mockery::mock(Builder::class);
        $query->shouldReceive('orderBy')->never();

        $criteria = new SortCriteria(['name']);
        $request = new Request(['sort' => 'password']);

        $criteria->apply($query, $request);
    }

    /**
     * Test sort allows any field if whitelist is empty.
     */
    public function test_sort_allows_any_with_empty_whitelist(): void
    {
        $query = \Mockery::mock(Builder::class);
        $query->shouldReceive('orderBy')
            ->with('anything', 'asc')
            ->once()
            ->andReturnSelf();

        $criteria = new SortCriteria([]);
        $request = new Request(['sort' => 'anything']);

        $criteria->apply($query, $request);
    }

    /**
     * Test sort returns query when no sort parameter.
     */
    public function test_sort_returns_query_without_sort(): void
    {
        $query = \Mockery::mock(Builder::class);
        $query->shouldReceive('orderBy')->never();

        $criteria = new SortCriteria(['name']);
        $request = new Request([]);

        $result = $criteria->apply($query, $request);

        $this->assertInstanceOf(Builder::class, $result);
    }
}
