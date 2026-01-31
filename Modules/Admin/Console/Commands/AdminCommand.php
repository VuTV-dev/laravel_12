<?php

namespace Modules\Admin\Console\Commands;

use App\Console\Commands\BaseCommand;

abstract class AdminCommand extends BaseCommand
{
    protected $signature = 'admin:run';
}
