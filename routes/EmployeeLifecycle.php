<?php

use App\Http\Controllers\EmployeeLifecycle\AwardController;
use App\Http\Controllers\EmployeeLifecycle\PromotionController;
use App\Http\Controllers\EmployeeLifecycle\ResignationController;
use App\Http\Controllers\EmployeeLifecycle\TerminationController;
use App\Http\Controllers\EmployeeLifecycle\TransferController;
use App\Http\Controllers\EmployeeLifecycle\WarningController;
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

        // transfer
        Route::group(['prefix' => 'transfer', 'as' => 'transfer.'], function () {
            Route::get('list', [TransferController::class, 'list'])->name('list');
            Route::get('table', [TransferController::class, 'table'])->name('table');
            Route::post('store', [TransferController::class, 'store'])->name('store');
            Route::get('form', [TransferController::class, 'form'])->name('form');
            Route::get('edit/{id}', [TransferController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [TransferController::class, 'update'])->name('update');
            Route::post('delete/{id}', [TransferController::class, 'delete'])->name('delete');
            Route::get('search', [TransferController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [TransferController::class, 'search_results'])->name('search_results');
        });

        // warning
        Route::group(['prefix' => 'warning', 'as' => 'warning.'], function () {
            Route::get('list', [WarningController::class, 'list'])->name('list');
            Route::get('table', [WarningController::class, 'table'])->name('table');
            Route::post('store', [WarningController::class, 'store'])->name('store');
            Route::get('form', [WarningController::class, 'form'])->name('form');
            Route::get('edit/{id}', [WarningController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [WarningController::class, 'update'])->name('update');
            Route::post('delete/{id}', [WarningController::class, 'delete'])->name('delete');
            Route::get('search', [WarningController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [WarningController::class, 'search_results'])->name('search_results');
        });

        // resignation
        Route::group(['prefix' => 'resignation', 'as' => 'resignation.'], function () {
            Route::get('list', [ResignationController::class, 'list'])->name('list');
            Route::get('table', [ResignationController::class, 'table'])->name('table');
            Route::post('store', [ResignationController::class, 'store'])->name('store');
            Route::get('form', [ResignationController::class, 'form'])->name('form');
            Route::get('edit/{id}', [ResignationController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [ResignationController::class, 'update'])->name('update');
            Route::post('delete/{id}', [ResignationController::class, 'delete'])->name('delete');
            Route::get('search', [ResignationController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [ResignationController::class, 'search_results'])->name('search_results');
        });

        // termination
        Route::group(['prefix' => 'termination', 'as' => 'termination.'], function () {
            Route::get('list', [TerminationController::class, 'list'])->name('list');
            Route::get('table', [TerminationController::class, 'table'])->name('table');
            Route::post('store', [TerminationController::class, 'store'])->name('store');
            Route::get('form', [TerminationController::class, 'form'])->name('form');
            Route::get('edit/{id}', [TerminationController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [TerminationController::class, 'update'])->name('update');
            Route::post('delete/{id}', [TerminationController::class, 'delete'])->name('delete');
            Route::get('search', [TerminationController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [TerminationController::class, 'search_results'])->name('search_results');
        });
    }
);