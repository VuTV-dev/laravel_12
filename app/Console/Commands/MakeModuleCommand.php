<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;

class MakeModuleCommand extends Command
{
    protected $signature = 'm:module {name : Module name (StudlyCase)}
                            {--force : Overwrite if module exists}
                            {--disabled : Create module but keep disabled}
                            {--plain : Create a plain module}
                            {--api : Create an API-only module}
                            {--with-web : Also keep web routes (Routes/web.php)}';

    protected $description = 'Create a new module and generate prefixed abstract base classes (AdminController, AdminMiddleware, ...) extending app base classes.';

    public function handle(): int
    {
        /** @var Filesystem $files */
        $files = $this->laravel['files'];

        $name = Str::studly((string) $this->argument('name'));
        $lower = Str::lower($name);

        $this->info("Creating module [$name]...");

        $args = [
            'name' => [$name],
            '--force' => (bool) $this->option('force'),
            '--disabled' => (bool) $this->option('disabled'),
        ];

        if ($this->option('plain')) {
            $args['--plain'] = true;
        }

        $withWeb = (bool) $this->option('with-web');
        $apiOnly = (bool) $this->option('api');

        // Default to API-only modules (no Routes/web.php) unless --with-web is explicitly provided.
        if (! $withWeb) {
            $args['--api'] = true;
        } elseif ($apiOnly) {
            // if user explicitly asks --api, respect it even if --with-web was provided
            $args['--api'] = true;
        }

        $code = $this->call('module:make', $args);
        if ($code !== 0) {
            return $code;
        }

        // API-only preference: remove Routes/web.php if it exists and make RouteServiceProvider resilient.
        if (! $withWeb) {
            $this->removeWebRoutesIfPresent($files, $name);
            $this->guardWebRoutesMapping($files, $name);
        }

        // Register module provider path in ModuleProvider::boot() and ::register()
            $providerFQN = 'Modules\\'.$name.'\\Providers\\'.$name.'ServiceProvider';
            $providerLine = 'app()->register(\\'.$providerFQN.'::class)';
            $this->insertProviderPath($files, $providerLine, '//:end-boot');
            $this->insertProviderPath($files, $providerLine, '//:end-register');

        // Generate prefixed module classes using custom stubs (stubs/modules/*.stub)
        $this->call('module:make-controller', [
            'controller' => $name,
            'module' => $name,
            '--plain' => true,
        ]);

        $this->call('module:make-middleware', [
            'name' => $name.'Middleware',
            'module' => $name,
        ]);

        $this->call('module:make-request', [
            'name' => $name.'Request',
            'module' => $name,
        ]);

        $this->call('module:make-resource', [
            'name' => $name.'Resource',
            'module' => $name,
        ]);

        $this->generateFromStub(
            $files,
            base_path('stubs/modules/scaffold/module-criteria-base.stub'),
            base_path('Modules/'.$name.'/Http/Queries/Criteria/'.$name.'Criteria.php'),
            [
                'MODULE_NAMESPACE' => config('modules.namespace', 'Modules'),
                'STUDLY_NAME' => $name,
            ]
        );

        $this->call('module:make-job', [
            'name' => $name.'Job',
            'module' => $name,
        ]);

        $this->call('module:make-command', [
            'name' => $name.'Command',
            'module' => $name,
            '--command' => $lower.':run',
        ]);

        // Actions / Queries are custom conventions (no built-in nwidart generators)
        $moduleRoot = base_path('Modules/'.$name);

        $this->generateFromStub(
            $files,
            base_path('stubs/modules/scaffold/module-action.stub'),
            $moduleRoot.'/Http/Actions/'.$name.'Action.php',
            [
                'MODULE_NAMESPACE' => config('modules.namespace', 'Modules'),
                'STUDLY_NAME' => $name,
            ]
        );

        $this->generateFromStub(
            $files,
            base_path('stubs/modules/scaffold/module-query.stub'),
            $moduleRoot.'/Http/Queries/'.$name.'Query.php',
            [
                'MODULE_NAMESPACE' => config('modules.namespace', 'Modules'),
                'STUDLY_NAME' => $name,
            ]
        );

        $this->newLine();
        $this->info("Module [$name] ready.");
        $this->line("Generated: {$name}Controller, {$name}Middleware, {$name}Request, {$name}Resource, {$name}Action, {$name}Query, {$name}Job, {$name}Command");

        return 0;
    }

    private function removeWebRoutesIfPresent(Filesystem $files, string $module): void
    {
        $webRoutesPath = base_path('Modules/'.$module.'/Routes/web.php');
        if ($files->exists($webRoutesPath)) {
            $files->delete($webRoutesPath);
            $this->line("Removed: {$webRoutesPath}");
        }
    }

    private function guardWebRoutesMapping(Filesystem $files, string $module): void
    {
        $providerPath = base_path('Modules/'.$module.'/Providers/RouteServiceProvider.php');
        if (! $files->exists($providerPath)) {
            return;
        }

        $contents = $files->get($providerPath);
        if (str_contains($contents, "is_file(module_path")) {
            return;
        }

        // Guard the web route mapping so missing Routes/web.php won't break boot.
        $search = "\$this->mapApiRoutes();\n        \$this->mapWebRoutes();";
        $replace = "\$this->mapApiRoutes();\n\n        if (is_file(module_path(\$this->name, '/Routes/web.php'))) {\n            \$this->mapWebRoutes();\n        }";

        if (str_contains($contents, $search)) {
            $updated = str_replace($search, $replace, $contents);
            $files->put($providerPath, $updated);
            $this->line("Updated: {$providerPath} (guard web routes mapping)");
        }
    }


    private function insertProviderPath(Filesystem $files, string $lineToInsert, string $marker): void
    {
        $moduleProviderPath = base_path('app/Providers/ModuleProvider.php');
        if (! $files->exists($moduleProviderPath)) {
            $this->warn("ModuleProvider.php not found: {$moduleProviderPath}");
            return;
        }
        $contents = $files->get($moduleProviderPath);
        // Insert the given line before the marker, regardless of indent
        $lines = explode("\n", $contents);
        $newLines = [];
        $inserted = false;

        $lineToInsert = rtrim($lineToInsert);
        if ($lineToInsert !== '' && !str_ends_with($lineToInsert, ';')) {
            $lineToInsert .= ';';
        }

        foreach ($lines as $line) {
            // Insert before the marker line
            if (strpos(trim($line), $marker) === 0 && !$inserted) {
                // Only treat as duplicate if the same line is already right above this marker
                // (so having it in boot() won't block inserting it into register()).
                $already = false;
                for ($idx = count($newLines) - 1; $idx >= 0; $idx--) {
                    $prev = trim($newLines[$idx]);
                    if ($prev === '') {
                        continue;
                    }
                    $already = ($prev === trim($lineToInsert));
                    break;
                }

                if (! $already && $lineToInsert !== '') {
                    $indent = preg_replace('/[^ \t].*/', '', $line);
                    $newLines[] = $indent . $lineToInsert;
                }
                $inserted = true;
            }
            $newLines[] = $line;
        }
        $updated = implode("\n", $newLines);
        if ($updated !== $contents) {
            $files->put($moduleProviderPath, $updated);
            $this->line("Registered provider in ModuleProvider ({$marker}): {$lineToInsert}");
        }
    }

    private function generateFromStub(Filesystem $files, string $stubPath, string $targetPath, array $replacements): void
    {
        if (! $files->exists($stubPath)) {
            $this->warn("Stub not found: {$stubPath}");
            return;
        }

        $contents = $files->get($stubPath);
        foreach ($replacements as $key => $value) {
            $contents = str_replace('$'.strtoupper($key).'$', $value, $contents);
        }

        $dir = dirname($targetPath);
        if (! $files->isDirectory($dir)) {
            $files->makeDirectory($dir, 0775, true);
        }

        $files->put($targetPath, $contents);
        $this->components->task("Generating file {$targetPath}", fn () => true);
    }
}

