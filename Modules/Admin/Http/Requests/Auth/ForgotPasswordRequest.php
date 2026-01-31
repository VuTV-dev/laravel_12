<?php

namespace Modules\Admin\Http\Requests\Auth;

use Modules\Admin\Http\Requests\AdminRequest;

class ForgotPasswordRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
        ];
    }
}
