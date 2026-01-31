<?php

namespace Modules\Admin\Http\Resources;

use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;

abstract class AdminResource extends BaseResource
{
    protected function fields(Request $request): array
    {
        return [];
    }
}
