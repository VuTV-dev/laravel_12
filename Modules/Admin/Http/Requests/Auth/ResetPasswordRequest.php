<?php

namespace Modules\Admin\Http\Requests\Auth;

use Modules\Admin\Http\Requests\AdminRequest;

class ResetPasswordRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ];
    }
}
