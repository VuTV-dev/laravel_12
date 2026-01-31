<?php

namespace Modules\Admin\Http\Requests\Auth;

use Modules\Admin\Http\Requests\AdminRequest;

class ChangePasswordRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ];
    }
}
