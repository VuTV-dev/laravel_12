<?php

namespace App\Providers;

class ModuleProvider
{
    public static function boot(): void
    {
        app()->register(\Modules\Admin\Providers\AdminServiceProvider::class);
        //:end-boot
        //: Replace
    }

    public static function register(): void
    {
        app()->register(\Modules\Admin\Providers\AdminServiceProvider::class);
        //:end-register
        //: Replace
    }
}
