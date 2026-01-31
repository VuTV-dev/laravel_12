<?php

namespace Modules\Admin\Http\Requests;

use App\Http\Requests\BaseRequest;

abstract class AdminRequest extends BaseRequest
{
    public function rules(): array
    {
        return [];
    }
}
