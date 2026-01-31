<?php

namespace Modules\Admin\Http\Requests;

use App\Http\Requests\SelectItemRequest;

class TaskSelectItemRequest extends SelectItemRequest
{
    /**
     * Set the model used by this select endpoint.
     *
     * @var class-string<\Illuminate\Database\Eloquent\Model>
     */
    protected string $model = '';
}
