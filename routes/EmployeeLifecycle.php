<?php

use App\Http\Controllers\EmployeeLifecycle\AwardController;
use App\Http\Controllers\EmployeeLifecycle\PromotionController;
use Illuminate\Support\Facades\Route;

Route::group(
    ['prefix' => 'EmployeeLifecycle', 'as' => 'EmployeeLifecycle.', 'middleware' => 'auth'],
    function () {

        // Menu
        Route::get('menu', function () {
            return view('EmployeeLifecycle.menu');
        })->name('menu');


        // award
        Route::group(['prefix' => 'award', 'as' => 'award.'], function () {
            Route::get('list', [AwardController::class, 'list'])->name('list');
            Route::get('table', [AwardController::class, 'table'])->name('table');
            Route::post('store', [AwardController::class, 'store'])->name('store');
            Route::get('form', [AwardController::class, 'form'])->name('form');
            Route::get('edit/{id}', [AwardController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [AwardController::class, 'update'])->name('update');
            Route::post('delete/{id}', [AwardController::class, 'delete'])->name('delete');
            Route::get('search', [AwardController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [AwardController::class, 'search_results'])->name('search_results');
        });

        // promotion
        Route::group(['prefix' => 'promotion', 'as' => 'promotion.'], function () {
            Route::get('list', [PromotionController::class, 'list'])->name('list');
            Route::get('table', [PromotionController::class, 'table'])->name('table');
            Route::post('store', [PromotionController::class, 'store'])->name('store');
            Route::get('form', [PromotionController::class, 'form'])->name('form');
            Route::get('edit/{id}', [PromotionController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [PromotionController::class, 'update'])->name('update');
            Route::post('delete/{id}', [PromotionController::class, 'delete'])->name('delete');
            Route::get('search', [PromotionController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [PromotionController::class, 'search_results'])->name('search_results');
        });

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