<?php

namespace App\Console\Commands;

use App\Console\Commands\Concerns\AsksToOverwriteExisting;
use App\Console\Commands\Concerns\GeneratesModuleFiles;
use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;

class MakeModuleControllerCommand extends Command
{
    use GeneratesModuleFiles;
    use AsksToOverwriteExisting;

    protected $signature = 'm:controller {module : Module name (StudlyCase)} {name : Controller name (StudlyCase, no Controller suffix)}';
    protected $description = 'Interactively create a controller and optionally related request, action, query, resource classes for a module.';

    public function handle(): int
    {
        $module = Str::studly($this->argument('module'));
        $controllerClass = $this->studlyWithSuffix((string) $this->argument('name'), 'Controller');
        $name = substr($controllerClass, 0, max(0, strlen($controllerClass) - strlen('Controller')));
        $files = $this->laravel['files'];

        $moduleRoot = $this->moduleRoot($module);

        $selectedAnyRequest = false;

        $createRequestChoice = 'no';
        $searchRequestChoice = 'no';
        $actionChoice = 'no';
        $queryChoice = 'no';

        // Step 1: CreateRequest
        $createRequestClass = $this->studlyWithSuffix($name.'Create', 'Request');
        $createRequestPath = $moduleRoot."/Http/Requests/{$createRequestClass}.php";
        $createRequestChoice = $this->confirmCreateOrOverwrite($files, "Create {$createRequestClass} for module {$module}?", $createRequestPath, true);
        if ($createRequestChoice !== 'no') {
            $selectedAnyRequest = true;
        }
        if ($createRequestChoice === 'create' || $createRequestChoice === 'overwrite') {
            $args = ['module' => $module, 'name' => $createRequestClass];
            if ($createRequestChoice === 'overwrite') {
                $args['--force'] = true;
            }
            $this->call('m:request', $args);
        }
        // Step 2: SearchRequest
        $searchRequestClass = $this->studlyWithSuffix($name.'Search', 'Request');
        $searchRequestPath = $moduleRoot."/Http/Requests/{$searchRequestClass}.php";
        $searchRequestChoice = $this->confirmCreateOrOverwrite($files, "Create {$searchRequestClass} for module {$module}?", $searchRequestPath, true);
        if ($searchRequestChoice !== 'no') {
            $selectedAnyRequest = true;
        }
        if ($searchRequestChoice === 'create' || $searchRequestChoice === 'overwrite') {
            $args = ['module' => $module, 'name' => $searchRequestClass];
            if ($searchRequestChoice === 'overwrite') {
                $args['--force'] = true;
            }
            $this->call('m:request', $args);
        }
        // Step 3: Action
        $actionClass = $this->studlyWithSuffix($name, 'Action');
        $actionPath = $moduleRoot."/Http/Actions/{$actionClass}.php";
        $actionChoice = $this->confirmCreateOrOverwrite($files, "Create {$actionClass} for module {$module}?", $actionPath, true);
        if ($actionChoice === 'create' || $actionChoice === 'overwrite') {
            $args = ['module' => $module, 'name' => $actionClass];
            if ($actionChoice === 'overwrite') {
                $args['--force'] = true;
            }
            $this->call('m:action', $args);
        }
        // Step 4: Query
        $queryClass = $this->studlyWithSuffix($name, 'Query');
        $queryPath = $moduleRoot."/Http/Queries/{$queryClass}.php";
        $queryChoice = $this->confirmCreateOrOverwrite($files, "Create {$queryClass} for module {$module}?", $queryPath, true);
        if ($queryChoice === 'create' || $queryChoice === 'overwrite') {
            $args = ['module' => $module, 'name' => $queryClass];
            if ($queryChoice === 'overwrite') {
                $args['--force'] = true;
            }
            $this->call('m:query', $args);
        }
        // Step 5: Resource
        $resourceClass = $this->studlyWithSuffix($name, 'Resource');
        $resourcePath = $moduleRoot."/Http/Resources/{$resourceClass}.php";
        $resourceChoice = $this->confirmCreateOrOverwrite($files, "Create {$resourceClass} for module {$module}?", $resourcePath, true);
        if ($resourceChoice === 'create' || $resourceChoice === 'overwrite') {
            $args = ['module' => $module, 'name' => $resourceClass];
            if ($resourceChoice === 'overwrite') {
                $args['--force'] = true;
            }
            $this->call('m:resource', $args);
        }

        // Step 5.5: Optional shared app model
        // This uses the shared wizard command (m:model) and does NOT create a module model.
        if ($this->confirm("Create shared app model {$name}?", false)) {
            $this->call('m:model', ['name' => $name]);
        }

        // Step 6: Always create controller
        $controllerName = $controllerClass;
        $controllerPath = base_path("Modules/{$module}/Http/Controllers/{$controllerName}.php");
        $baseController = $module.'Controller';

        $useEntryDataTrait = false;
        if ($selectedAnyRequest || $files->exists($actionPath) || $files->exists($queryPath)) {
            $useEntryDataTrait = $this->confirm('Use EntryDataTrait in the controller?', true);
        }

        $useSelectItems = false;
        if ($this->input->isInteractive()) {
            $useSelectItems = $this->confirm('Enable select-items API for this controller?', false);
        }

        $overwriteController = false;
        if ($files->exists($controllerPath)) {
            $overwriteController = $this->confirm("File exists: {$controllerPath}. Overwrite?", false);
            if (! $overwriteController) {
                $this->info("Keeping existing {$controllerName}.");
                return 0;
            }
        }
        $stubPath = base_path('stubs/modules/scaffold/module-controller.stub');
        if ($files->exists($stubPath)) {
            $stub = $files->get($stubPath);

            $extraImports = '';
            $classTraits = '';
            if ($useEntryDataTrait) {
                $defaultRequestClass = $this->studlyWithSuffix($name, 'Request');
                $defaultRequestPath = $moduleRoot."/Http/Requests/{$defaultRequestClass}.php";

                // Wrapper fallback order for requests:
                // 1) <Name>CreateRequest / <Name>SearchRequest (if exists)
                // 2) <Name>Request (module-level default)
                // 3) App\Http\Requests\BaseRequest
                $actionToUse = $files->exists($actionPath) ? $actionClass : null;
                $queryToUse = $files->exists($queryPath) ? $queryClass : null;

                if (! $files->exists($defaultRequestPath)) {
                    $needsDefaultRequest = ($actionToUse && ! $files->exists($createRequestPath))
                        || ($queryToUse && ! $files->exists($searchRequestPath));

                    if ($needsDefaultRequest) {
                        $this->call('m:request', ['module' => $module, 'name' => $defaultRequestClass]);
                    }
                }

                $createRequestToUse = $files->exists($createRequestPath)
                    ? $createRequestClass
                    : ($files->exists($defaultRequestPath) ? $defaultRequestClass : 'BaseRequest');

                $searchRequestToUse = $files->exists($searchRequestPath)
                    ? $searchRequestClass
                    : ($files->exists($defaultRequestPath) ? $defaultRequestClass : 'BaseRequest');

                $imports = [
                    'App\\Http\\Controllers\\Traits\\EntryDataTrait',
                ];

                if ($createRequestToUse === 'BaseRequest' || $searchRequestToUse === 'BaseRequest') {
                    $imports[] = 'App\\Http\\Requests\\BaseRequest';
                }

                if ($actionToUse) {
                    $imports[] = "Modules\\{$module}\\Http\\Actions\\{$actionToUse}";
                }
                if ($queryToUse) {
                    $imports[] = "Modules\\{$module}\\Http\\Queries\\{$queryToUse}";
                }
                if ($createRequestToUse) {
                    if ($createRequestToUse !== 'BaseRequest') {
                        $imports[] = "Modules\\{$module}\\Http\\Requests\\{$createRequestToUse}";
                    }
                }
                if ($searchRequestToUse) {
                    if ($searchRequestToUse !== 'BaseRequest') {
                        $imports[] = "Modules\\{$module}\\Http\\Requests\\{$searchRequestToUse}";
                    }
                }

                $imports = array_values(array_unique($imports));
                $extraImports = "\n".collect($imports)->map(fn ($i) => "use {$i};")->implode("\n");

                $wrappers = '';
                $traitAdaptations = [];

                $hasCreate = (bool) ($actionToUse);
                $hasUpdate = (bool) ($actionToUse);
                $hasDelete = (bool) ($actionToUse);
                $hasSearch = (bool) ($queryToUse);
                $hasDetail = (bool) ($queryToUse);

                if ($hasCreate) {
                    $traitAdaptations[] = '        create as protected traitCreate;';
                    $wrappers .= "    public function create({$actionToUse} \$action, {$createRequestToUse} \$request, string \$operation = 'create')\n";
                    $wrappers .= "    {\n";
                    $wrappers .= "        return \$this->traitCreate(\$action, \$request, \$operation);\n";
                    $wrappers .= "    }\n\n";
                }

                if ($hasUpdate) {
                    $traitAdaptations[] = '        update as protected traitUpdate;';
                    $wrappers .= "    public function update({$actionToUse} \$action, {$createRequestToUse} \$request, \$id, string \$operation = 'update')\n";
                    $wrappers .= "    {\n";
                    $wrappers .= "        return \$this->traitUpdate(\$action, \$request, \$id, \$operation);\n";
                    $wrappers .= "    }\n\n";
                }

                if ($hasDelete) {
                    $traitAdaptations[] = '        delete as protected traitDelete;';
                    $wrappers .= "    public function delete({$actionToUse} \$action, \$id, string \$operation = 'delete')\n";
                    $wrappers .= "    {\n";
                    $wrappers .= "        return \$this->traitDelete(\$action, \$id, \$operation);\n";
                    $wrappers .= "    }\n\n";
                }

                if ($hasSearch) {
                    $traitAdaptations[] = '        search as protected traitSearch;';
                    $wrappers .= "    public function search({$searchRequestToUse} \$request)\n";
                    $wrappers .= "    {\n";
                    $wrappers .= "        \$query = app()->makeWith({$queryToUse}::class, ['request' => \$request]);\n";
                    $wrappers .= "        return \$this->traitSearch(\$query);\n";
                    $wrappers .= "    }\n\n";
                }

                if ($hasDetail) {
                    $traitAdaptations[] = '        getDetail as protected traitGetDetail;';
                    $wrappers .= "    public function getDetail({$queryToUse} \$query, \$id)\n";
                    $wrappers .= "    {\n";
                    $wrappers .= "        return \$this->traitGetDetail(\$query, \$id);\n";
                    $wrappers .= "    }\n\n";
                }

                if ($wrappers !== '' && $traitAdaptations !== []) {
                    $classTraits = "    use EntryDataTrait {\n".implode("\n", $traitAdaptations)."\n    }\n\n".$wrappers;
                } else {
                    $classTraits = "    use EntryDataTrait;\n";
                }
            }

            $stub = str_replace([
                '$MODULE$',
                '$BASE_CONTROLLER$',
                '$CONTROLLER$',
                '$EXTRA_IMPORTS$',
                '$CLASS_TRAITS$'
            ], [
                $module,
                $baseController,
                $controllerName
                ,$extraImports,
                $classTraits
            ], $stub);
        } else {
            $imports = "use Modules\\$module\\Http\\Controllers\\$baseController;\n";
            $traits = '';
            if ($useEntryDataTrait) {
                $imports .= "\nuse App\\Http\\Controllers\\Traits\\EntryDataTrait;\n";
                $traits = "    use EntryDataTrait;\n\n";
            }
            $stub = "<?php\n\nnamespace Modules\\$module\\Http\\Controllers;\n\n{$imports}\nclass $controllerName extends $baseController\n{\n{$traits}    // ...\n}\n";
        }
        if (! $files->exists(dirname($controllerPath))) {
            $files->makeDirectory(dirname($controllerPath), 0775, true);
        }
        $files->put($controllerPath, $stub);
        $this->info("Created {$controllerName} for module {$module}.");

        if ($useSelectItems) {
            $this->newLine();
            $this->info('Adding select-items API...');
            $this->call('add:select-item', [
                'module' => $module,
                'controller' => $name,
            ]);
        }

        return 0;
    }
}
