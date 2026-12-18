<?php

use App\Http\Controllers\DeployConsoleController;
use App\Http\Middleware\EnsureDeployToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('_deploy')
    ->middleware(EnsureDeployToken::class)
    ->group(function () {
        Route::get('/', [DeployConsoleController::class, 'index'])->name('deploy.console');
        Route::get('/run', fn (Request $request) => redirect()->route('deploy.console', ['token' => $request->query('token')]));
        Route::post('/run', [DeployConsoleController::class, 'run'])->name('deploy.run');
    });
