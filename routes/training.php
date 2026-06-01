<?php

use App\Http\Controllers\Training\EmployeeTrainingController;
use App\Http\Controllers\Training\TrainingAssessmentController;
use App\Http\Controllers\Training\TrainingProgramController;
use App\Http\Controllers\Training\TrainingSessionController;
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

        // training_assessment
        Route::group(['prefix' => 'training_assessment', 'as' => 'training_assessment.'], function () {
            Route::get('list', [TrainingAssessmentController::class, 'list'])->name('list');
            Route::get('table', [TrainingAssessmentController::class, 'table'])->name('table');
            Route::post('store', [TrainingAssessmentController::class, 'store'])->name('store');
            Route::get('form', [TrainingAssessmentController::class, 'form'])->name('form');
            Route::get('edit/{id}', [TrainingAssessmentController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [TrainingAssessmentController::class, 'update'])->name('update');
            Route::post('delete/{id}', [TrainingAssessmentController::class, 'delete'])->name('delete');
            Route::get('search', [TrainingAssessmentController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [TrainingAssessmentController::class, 'search_results'])->name('search_results');
        });

        // training_session
        Route::group(['prefix' => 'training_session', 'as' => 'training_session.'], function () {
            Route::get('list', [TrainingSessionController::class, 'list'])->name('list');
            Route::get('table', [TrainingSessionController::class, 'table'])->name('table');
            Route::post('store', [TrainingSessionController::class, 'store'])->name('store');
            Route::get('form', [TrainingSessionController::class, 'form'])->name('form');
            Route::get('edit/{id}', [TrainingSessionController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [TrainingSessionController::class, 'update'])->name('update');
            Route::post('delete/{id}', [TrainingSessionController::class, 'delete'])->name('delete');
            Route::get('search', [TrainingSessionController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [TrainingSessionController::class, 'search_results'])->name('search_results');
        });

        // employee_training
        Route::group(['prefix' => 'employee_training', 'as' => 'employee_training.'], function () {
            Route::get('list', [EmployeeTrainingController::class, 'list'])->name('list');
            Route::get('table', [EmployeeTrainingController::class, 'table'])->name('table');
            Route::post('store', [EmployeeTrainingController::class, 'store'])->name('store');
            Route::get('form', [EmployeeTrainingController::class, 'form'])->name('form');
            Route::get('edit/{id}', [EmployeeTrainingController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [EmployeeTrainingController::class, 'update'])->name('update');
            Route::post('delete/{id}', [EmployeeTrainingController::class, 'delete'])->name('delete');
            Route::get('search', [EmployeeTrainingController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [EmployeeTrainingController::class, 'search_results'])->name('search_results');
        });
    }
);