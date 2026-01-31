<?php

namespace Modules\Admin\Http\Requests\Auth;

use Modules\Admin\Http\Requests\AdminRequest;

class LoginRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ];
    }
}
