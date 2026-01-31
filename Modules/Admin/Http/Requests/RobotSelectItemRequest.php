<?php

namespace Modules\Admin\Http\Requests;

use App\Http\Requests\SelectItemRequest;
use App\Models\Robot;

class RobotSelectItemRequest extends SelectItemRequest
{
    protected string $model = Robot::class;
}
