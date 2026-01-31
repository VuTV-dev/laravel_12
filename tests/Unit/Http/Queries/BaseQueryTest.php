<?php

namespace Tests\Unit\Http\Queries;

use App\Http\Queries\BaseQuery;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Mockery;
use Tests\TestCase;

class BaseQueryTest extends TestCase
{
    public function test_per_page_is_bounded_1_to_100(): void
    {
        $query1 = $this->makeQuery(new Request(['per_page' => 0]));
        $this->assertSame(1, $query1->publicPerPage());

        $query2 = $this->makeQuery(new Request(['per_page' => 999]));
        $this->assertSame(100, $query2->publicPerPage());

        $query3 = $this->makeQuery(new Request(['per_page' => 25]));
        $this->assertSame(25, $query3->publicPerPage());
    }

    public function test_page_is_at_least_1(): void
    {
        $query1 = $this->makeQuery(new Request(['page' => 0]));
        $this->assertSame(1, $query1->publicPage());

        $query2 = $this->makeQuery(new Request(['page' => -10]));
        $this->assertSame(1, $query2->publicPage());

        $query3 = $this->makeQuery(new Request(['page' => 3]));
        $this->assertSame(3, $query3->publicPage());
    }

    private function makeQuery(Request $request)
    {
        $builder = Mockery::mock(Builder::class);

        return new class($request, $builder) extends BaseQuery {
            public function __construct(Request $request, private Builder $builder)
            {
                parent::__construct($request);
            }

            protected function newQuery(): Builder
            {
                return $this->builder;
            }

            public function publicPerPage(): int
            {
                return $this->perPage();
            }

            public function publicPage(): int
            {
                return $this->page();
            }
        };
    }
}
