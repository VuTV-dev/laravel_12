<?php

namespace App\Console\Commands;

use App\Console\Commands\Concerns\AsksToOverwriteExisting;
use App\Console\Commands\Concerns\GeneratesModuleFiles;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;

class MakeModelCommand extends BaseCommand
{
    use GeneratesModuleFiles;
    use AsksToOverwriteExisting;

    protected $signature = 'm:model {name}
                            {--force : Overwrite if file exists}';

    protected $description = 'Interactively create an app model extending BaseModel, and optionally migration/factory/seeder.';

    public function handle()
    {
        /** @var Filesystem $files */
        $files = $this->laravel['files'];

        $rawName = Str::studly((string) $this->argument('name'));
        $modelClass = Str::endsWith($rawName, 'Model') ? Str::beforeLast($rawName, 'Model') : $rawName;

        $modelPath = app_path("Models/{$modelClass}.php");
        $modelAction = $this->confirmCreateOrOverwrite($files, "Create {$modelClass} model?", $modelPath, true);

        $createMigration = $this->confirm("Create migration for {$modelClass}?", true);
        $factoryClass = $modelClass.'Factory';
        $seederClass = $modelClass.'Seeder';

        $factoryPath = database_path("factories/{$factoryClass}.php");
        $factoryAction = $this->confirmCreateOrOverwrite($files, "Create {$factoryClass}?", $factoryPath, true);

        $seederPath = database_path("seeders/{$seederClass}.php");
        $seederAction = $this->confirmCreateOrOverwrite($files, "Create {$seederClass}?", $seederPath, false);

        if ($modelAction === 'create' || $modelAction === 'overwrite') {
            $contents = $this->renderStub($files, base_path('stubs/app/model.stub'), [
                'CLASS' => $modelClass,
            ]);

            try {
                $this->putFile($files, $modelPath, $contents, $modelAction === 'overwrite' || (bool) $this->option('force'));
            } catch (\RuntimeException $e) {
                $this->error($e->getMessage());
                return 1;
            }

            $this->info("Created: {$modelPath}");
        }

        if ($createMigration) {
            $table = Str::snake(Str::pluralStudly($modelClass));
            $migrationName = "create_{$table}_table";
            $existing = glob(database_path("migrations/*_{$migrationName}.php")) ?: [];

            $createAnother = true;
            if ($existing !== []) {
                $createAnother = $this->confirm("Migration for '{$table}' already exists. Create another one?", false);
            }

            if ($existing === [] || $createAnother) {
                $this->call('make:migration', [
                    'name' => $migrationName,
                    '--create' => $table,
                ]);
            }
        }

        if ($factoryAction === 'create' || $factoryAction === 'overwrite') {
            $contents = $this->renderStub($files, base_path('stubs/app/factory.stub'), [
                'CLASS' => $factoryClass,
                'MODEL_CLASS' => $modelClass,
            ]);

            try {
                $this->putFile($files, $factoryPath, $contents, $factoryAction === 'overwrite' || (bool) $this->option('force'));
            } catch (\RuntimeException $e) {
                $this->error($e->getMessage());
                return 1;
            }

            $this->info("Created: {$factoryPath}");
        }

        if ($seederAction === 'create' || $seederAction === 'overwrite') {
            $contents = $this->renderStub($files, base_path('stubs/app/seeder.stub'), [
                'CLASS' => $seederClass,
                'MODEL_CLASS' => $modelClass,
            ]);

            try {
                $this->putFile($files, $seederPath, $contents, $seederAction === 'overwrite' || (bool) $this->option('force'));
            } catch (\RuntimeException $e) {
                $this->error($e->getMessage());
                return 1;
            }

            $this->info("Created: {$seederPath}");
        }

        return 0;
    }
}
