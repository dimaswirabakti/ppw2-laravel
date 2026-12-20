<?php

use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\ProjectController;
use App\Http\Controllers\Api\V1\TokenController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->middleware('throttle:api')->group(function () {
    Route::post('tokens', [TokenController::class, 'store'])->middleware('throttle:login')->name('tokens.store');

    Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('projects', [ProjectController::class, 'index'])->name('projects.index');

    Route::middleware('auth:sanctum')->group(function () {
        Route::delete('tokens', [TokenController::class, 'destroy'])->name('tokens.destroy');
        Route::get('projects/mine', [ProjectController::class, 'mine'])->name('projects.mine');
        Route::post('projects', [ProjectController::class, 'store'])->name('projects.store');
        Route::match(['put', 'patch'], 'projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
        Route::delete('projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
    });

    Route::get('projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
    Route::get('technologies', 'App\Http\Controllers\Api\V1\TechnologyController@index')->name('technologies.index');
});
