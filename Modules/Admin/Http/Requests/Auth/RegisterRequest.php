<?php

namespace Modules\Admin\Http\Requests\Auth;

use Modules\Admin\Http\Requests\AdminRequest;

class RegisterRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:6'],
        ];
    }
}
