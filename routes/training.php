<?php

use App\Http\Controllers\Training\TrainingProgramController;
use App\Http\Controllers\Training\TrainingTypeController;
use Illuminate\Support\Facades\Route;

Route::group(
    ['prefix' => 'training', 'as' => 'training.', 'middleware' => 'auth'],
    function () {

        // Menu
        Route::get('menu', function () {
            return view('training.menu');
        })->name('menu');


        // training_type
        Route::group(['prefix' => 'training_type', 'as' => 'training_type.'], function () {
            Route::get('list', [TrainingTypeController::class, 'list'])->name('list');
            Route::get('table', [TrainingTypeController::class, 'table'])->name('table');
            Route::post('store', [TrainingTypeController::class, 'store'])->name('store');
            Route::get('form', [TrainingTypeController::class, 'form'])->name('form');
            Route::get('edit/{id}', [TrainingTypeController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [TrainingTypeController::class, 'update'])->name('update');
            Route::post('update_status/{id}', [TrainingTypeController::class, 'update_status'])->name('update_status');
            Route::get('departments_by_branch', [TrainingTypeController::class, 'departments_by_branch'])->name('departments_by_branch');
            Route::post('delete/{id}', [TrainingTypeController::class, 'delete'])->name('delete');
            Route::get('search', [TrainingTypeController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [TrainingTypeController::class, 'search_results'])->name('search_results');
        });

        // training_program
        Route::group(['prefix' => 'training_program', 'as' => 'training_program.'], function () {
            Route::get('list', [TrainingProgramController::class, 'list'])->name('list');
            Route::get('table', [TrainingProgramController::class, 'table'])->name('table');
            Route::post('store', [TrainingProgramController::class, 'store'])->name('store');
            Route::get('form', [TrainingProgramController::class, 'form'])->name('form');
            Route::get('edit/{id}', [TrainingProgramController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [TrainingProgramController::class, 'update'])->name('update');
            Route::post('delete/{id}', [TrainingProgramController::class, 'delete'])->name('delete');
            Route::get('search', [TrainingProgramController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [TrainingProgramController::class, 'search_results'])->name('search_results');
        });
    }
);