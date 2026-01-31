<?php

namespace Modules\Admin\Http\Queries;

use App\Http\Queries\Traits\SelectItemQueryTrait;
use App\Models\Robot;
use Illuminate\Database\Eloquent\Builder;

class RobotQuery extends AdminQuery
{
    use SelectItemQueryTrait;

    protected function newQuery(): Builder
    {
        return Robot::query();
    }

    protected function filters(): array
    {
        return [
            ['name', 'like'],
            ['type', 'like'],
            ['serial_number', 'like'],
            ['status', '='],
        ];
    }
}
