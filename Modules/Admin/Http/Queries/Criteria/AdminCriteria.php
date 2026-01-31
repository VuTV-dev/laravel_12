<?php

namespace Modules\Admin\Http\Queries\Criteria;

use App\Http\Queries\Criteria\BaseCriteria;
use Illuminate\Database\Eloquent\Builder;

abstract class AdminCriteria extends BaseCriteria
{
    public function apply(Builder $query, array $data): Builder
    {
        return $query;
    }
}
