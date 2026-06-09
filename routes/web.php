<?php

use App\Http\Controllers\client\ProjectController;
use App\Http\Controllers\client\TaskController;
use Illuminate\Support\Facades\Route;

Route::prefix('')->group(function () {
    Route::get('/', [TaskController::class, 'index'])->name('homepage');

    // Project Controler Group
    Route::prefix('project')->controller(ProjectController::class)->group(function () {
        Route::get('', 'index')->name('create.project');
        Route::post('store-project', 'store')->name('store.project');
    });

    // Tasks Controller Group

    Route::prefix('tasks')->controller(TaskController::class)->group(function () {
        Route::post('store-task', 'store')->name('store.task');
        Route::post('reorder-task', 'reorder')->name('reorder.tasks');
        Route::get('edit-task/{task}', 'edit')->name('edit.task');
        Route::put('update-task/{task}', 'update')->name('update.task');
        Route::post('delete-task', 'destroy')->name('delete.task');
    });

});
