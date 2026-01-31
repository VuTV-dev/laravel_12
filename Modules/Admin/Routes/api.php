<?php

use Modules\Admin\Http\Controllers\TaskController;

use Illuminate\Support\Facades\Route;
use Modules\Admin\Http\Controllers\RobotController;

/*
|--------------------------------------------------------------------------
| Module API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your module.
|
*/

Route::prefix(strtolower('Admin'))
    ->as(strtolower('Admin').'.')
    ->group(function () {
        require __DIR__.'/auth.php';


        Route::middleware('auth:sanctum')->prefix('tasks')->group(function () {
            Route::post('select-items', [TaskController::class, 'getListSelect']);
        });
        Route::middleware('auth:sanctum')->prefix('robots')->group(function () {
            Route::post('search', [RobotController::class, 'search']);
            Route::post('select-items', [RobotController::class, 'getListSelect']);
            Route::get('{id}', [RobotController::class, 'getDetail']);

            Route::post('/', [RobotController::class, 'create']);
            Route::put('{id}', [RobotController::class, 'update']);
            Route::delete('{id}', [RobotController::class, 'delete']);
        });
    });
