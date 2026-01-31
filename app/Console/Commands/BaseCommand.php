<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

abstract class BaseCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:name';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * Default implementation returns 0. Override in concrete commands.
     */
    public function handle()
    {
        return 0;
    }

    /**
     * Helper method to output info message.
     */
    public function info($string, $verbosity = null): void
    {
        parent::info($string, $verbosity);
    }

    /**
     * Helper method to output error message.
     */
    public function error($string, $verbosity = null): void
    {
        parent::error($string, $verbosity);
    }

    /**
     * Helper method to output warning message.
     */
    public function warn($string, $verbosity = null): void
    {
        parent::warn($string, $verbosity);
    }
}
