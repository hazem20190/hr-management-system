<?php

use App\Http\Controllers\organization_structure\AwardTypeController;
use Illuminate\Support\Facades\Route;

Route::group(
    ['prefix' => 'organization_structure', 'as' => 'organization_structure.', 'middleware' => 'auth'],
    function () {

        // Menu
        Route::get('menu', function () {
            return view('organization_structure.menu');
        })->name('menu');


        // award_type
        Route::group(['prefix' => 'award_type', 'as' => 'award_type.'], function () {
            Route::get('list', [AwardTypeController::class, 'list'])->name('list');
            Route::get('table', [AwardTypeController::class, 'table'])->name('table');
            Route::post('store', [AwardTypeController::class, 'store'])->name('store');
            Route::get('form', [AwardTypeController::class, 'form'])->name('form');
            Route::get('edit/{id}', [AwardTypeController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [AwardTypeController::class, 'update'])->name('update');
            Route::post('delete/{id}', [AwardTypeController::class, 'delete'])->name('delete');
            Route::get('search', [AwardTypeController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [AwardTypeController::class, 'search_results'])->name('search_results');
        });

        // biometric
        // Route::group(['prefix' => 'biometric', 'as' => 'biometric.'], function () {
        //     Route::get('list', [BiometricController::class, 'list'])->name('list');
        //     Route::get('table', [BiometricController::class, 'table'])->name('table');
        //     Route::post('store', [BiometricController::class, 'store'])->name('store');
        //     Route::get('form', [BiometricController::class, 'form'])->name('form');
        //     Route::get('edit/{id}', [BiometricController::class, 'edit'])->name('edit');
        //     Route::post('update/{id}', [BiometricController::class, 'update'])->name('update');
        //     Route::post('delete/{id}', [BiometricController::class, 'delete'])->name('delete');
        //     Route::get('search', [BiometricController::class, 'search_form'])->name('search_form');
        //     Route::get('search-results', [BiometricController::class, 'search_results'])->name('search_results');
        // });

        // regularization
        // Route::group(['prefix' => 'regularization', 'as' => 'regularization.'], function () {
        //     Route::get('list', [RegularizationController::class, 'list'])->name('list');
        //     Route::get('table', [RegularizationController::class, 'table'])->name('table');
        //     Route::post('store', [RegularizationController::class, 'store'])->name('store');
        //     Route::get('form', [RegularizationController::class, 'form'])->name('form');
        //     Route::get('edit/{id}', [RegularizationController::class, 'edit'])->name('edit');
        //     Route::post('update/{id}', [RegularizationController::class, 'update'])->name('update');
        //     Route::post('delete/{id}', [RegularizationController::class, 'delete'])->name('delete');
        //     Route::get('search', [RegularizationController::class, 'search_form'])->name('search_form');
        //     Route::get('search-results', [RegularizationController::class, 'search_results'])->name('search_results');
        // });

        // policy
        // Route::group(['prefix' => 'policy', 'as' => 'policy.'], function () {
        //     Route::get('list', [PolicyController::class, 'list'])->name('list');
        //     Route::get('table', [PolicyController::class, 'table'])->name('table');
        //     Route::post('store', [PolicyController::class, 'store'])->name('store');
        //     Route::get('form', [PolicyController::class, 'form'])->name('form');
        //     Route::get('edit/{id}', [PolicyController::class, 'edit'])->name('edit');
        //     Route::post('update/{id}', [PolicyController::class, 'update'])->name('update');
        //     Route::post('delete/{id}', [PolicyController::class, 'delete'])->name('delete');
        //     Route::get('search', [PolicyController::class, 'search_form'])->name('search_form');
        //     Route::get('search-results', [PolicyController::class, 'search_results'])->name('search_results');
        // });
    }
);