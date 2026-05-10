<?php

use App\Http\Controllers\performance\EmployeeReviewController;
use App\Http\Controllers\performance\GoalController;
use App\Http\Controllers\performance\GoalTypeController;
use App\Http\Controllers\performance\IndicatorCategoryController;
use App\Http\Controllers\performance\IndicatorController;
use App\Http\Controllers\performance\ReviewCycleController;
use Illuminate\Support\Facades\Route;

Route::group(
    ['prefix' => 'performance', 'as' => 'performance.', 'middleware' => 'auth'],
    function () {

        // Menu
        Route::get('menu', function () {
            return view('performance.menu');
        })->name('menu');


        // indicator category
        Route::group(['prefix' => 'indicator_category', 'as' => 'indicator_category.'], function () {
            Route::get('list', [IndicatorCategoryController::class, 'list'])->name('list');
            Route::get('table', [IndicatorCategoryController::class, 'table'])->name('table');
            Route::post('store', [IndicatorCategoryController::class, 'store'])->name('store');
            Route::get('form', [IndicatorCategoryController::class, 'form'])->name('form');
            Route::get('edit/{id}', [IndicatorCategoryController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [IndicatorCategoryController::class, 'update'])->name('update');
            Route::post('delete/{id}', [IndicatorCategoryController::class, 'delete'])->name('delete');
            Route::get('search', [IndicatorCategoryController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [IndicatorCategoryController::class, 'search_results'])->name('search_results');
        });

        // indicator
        Route::group(['prefix' => 'indicator', 'as' => 'indicator.'], function () {
            Route::get('list', [IndicatorController::class, 'list'])->name('list');
            Route::get('table', [IndicatorController::class, 'table'])->name('table');
            Route::post('store', [IndicatorController::class, 'store'])->name('store');
            Route::get('form', [IndicatorController::class, 'form'])->name('form');
            Route::get('edit/{id}', [IndicatorController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [IndicatorController::class, 'update'])->name('update');
            Route::post('delete/{id}', [IndicatorController::class, 'delete'])->name('delete');
            Route::get('search', [IndicatorController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [IndicatorController::class, 'search_results'])->name('search_results');
        });

        // goal_type
        Route::group(['prefix' => 'goal_type', 'as' => 'goal_type.'], function () {
            Route::get('list', [GoalTypeController::class, 'list'])->name('list');
            Route::get('table', [GoalTypeController::class, 'table'])->name('table');
            Route::post('store', [GoalTypeController::class, 'store'])->name('store');
            Route::get('form', [GoalTypeController::class, 'form'])->name('form');
            Route::get('edit/{id}', [GoalTypeController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [GoalTypeController::class, 'update'])->name('update');
            Route::post('delete/{id}', [GoalTypeController::class, 'delete'])->name('delete');
            Route::get('search', [GoalTypeController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [GoalTypeController::class, 'search_results'])->name('search_results');
        });

        // goal
        Route::group(['prefix' => 'goal', 'as' => 'goal.'], function () {
            Route::get('list', [GoalController::class, 'list'])->name('list');
            Route::get('table', [GoalController::class, 'table'])->name('table');
            Route::post('store', [GoalController::class, 'store'])->name('store');
            Route::get('form', [GoalController::class, 'form'])->name('form');
            Route::get('edit/{id}', [GoalController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [GoalController::class, 'update'])->name('update');
            Route::post('delete/{id}', [GoalController::class, 'delete'])->name('delete');
            Route::get('search', [GoalController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [GoalController::class, 'search_results'])->name('search_results');
        });

        // review_cycle
        Route::group(['prefix' => 'review_cycle', 'as' => 'review_cycle.'], function () {
            Route::get('list', [ReviewCycleController::class, 'list'])->name('list');
            Route::get('table', [ReviewCycleController::class, 'table'])->name('table');
            Route::post('store', [ReviewCycleController::class, 'store'])->name('store');
            Route::get('form', [ReviewCycleController::class, 'form'])->name('form');
            Route::get('edit/{id}', [ReviewCycleController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [ReviewCycleController::class, 'update'])->name('update');
            Route::post('delete/{id}', [ReviewCycleController::class, 'delete'])->name('delete');
            Route::get('search', [ReviewCycleController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [ReviewCycleController::class, 'search_results'])->name('search_results');
        });

        // employee_review
        Route::group(['prefix' => 'employee_review', 'as' => 'employee_review.'], function () {
            Route::get('list', [EmployeeReviewController::class, 'list'])->name('list');
            Route::get('table', [EmployeeReviewController::class, 'table'])->name('table');
            Route::post('store', [EmployeeReviewController::class, 'store'])->name('store');
            Route::get('form', [EmployeeReviewController::class, 'form'])->name('form');
            Route::get('edit/{id}', [EmployeeReviewController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [EmployeeReviewController::class, 'update'])->name('update');
            Route::post('delete/{id}', [EmployeeReviewController::class, 'delete'])->name('delete');
            Route::get('search', [EmployeeReviewController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [EmployeeReviewController::class, 'search_results'])->name('search_results');
        });
    }
);
