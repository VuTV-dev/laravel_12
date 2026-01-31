<?php

namespace Modules\Admin\Http\Queries;

use App\Http\Queries\BaseQuery;
use Illuminate\Database\Eloquent\Builder;

abstract class AdminQuery extends BaseQuery
{
    // Implement `newQuery(): Builder` in concrete queries.
}
