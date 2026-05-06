<?php

use App\Http\Controllers\leave\ApplicationController;
use App\Http\Controllers\leave\BalanceController;
use App\Http\Controllers\leave\LeaveTypeController;
use App\Http\Controllers\leave\PolicyController;
use Illuminate\Support\Facades\Route;

Route::group(
    ['prefix' => 'leave', 'as' => 'leave.', 'middleware' => 'auth'],
    function () {

        // Menu
        Route::get('menu', function () {
            return view('leave.menu');
        })->name('menu');


        // type
        Route::group(['prefix' => 'type', 'as' => 'type.'], function () {
            Route::get('list', [LeaveTypeController::class, 'list'])->name('list');
            Route::get('table', [LeaveTypeController::class, 'table'])->name('table');
            Route::post('store', [LeaveTypeController::class, 'store'])->name('store');
            Route::get('form', [LeaveTypeController::class, 'form'])->name('form');
            Route::get('edit/{id}', [LeaveTypeController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [LeaveTypeController::class, 'update'])->name('update');
            Route::post('delete/{id}', [LeaveTypeController::class, 'delete'])->name('delete');
            Route::get('search', [LeaveTypeController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [LeaveTypeController::class, 'search_results'])->name('search_results');
        });

        // application
        Route::group(['prefix' => 'application', 'as' => 'application.'], function () {
            Route::get('list', [ApplicationController::class, 'list'])->name('list');
            Route::get('table', [ApplicationController::class, 'table'])->name('table');
            Route::post('store', [ApplicationController::class, 'store'])->name('store');
            Route::get('form', [ApplicationController::class, 'form'])->name('form');
            Route::get('edit/{id}', [ApplicationController::class, 'edit'])->name('edit');
            Route::post('update_status/{id}', [ApplicationController::class, 'updateStatus'])->name('update_status');
            Route::post('update/{id}', [ApplicationController::class, 'update'])->name('update');
            Route::post('delete/{id}', [ApplicationController::class, 'delete'])->name('delete');
            Route::get('search', [ApplicationController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [ApplicationController::class, 'search_results'])->name('search_results');
        });

        // policy
        Route::group(['prefix' => 'policy', 'as' => 'policy.'], function () {
            Route::get('list', [PolicyController::class, 'list'])->name('list');
            Route::get('table', [PolicyController::class, 'table'])->name('table');
            Route::post('store', [PolicyController::class, 'store'])->name('store');
            Route::get('form', [PolicyController::class, 'form'])->name('form');
            Route::get('edit/{id}', [PolicyController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [PolicyController::class, 'update'])->name('update');
            Route::post('delete/{id}', [PolicyController::class, 'delete'])->name('delete');
            Route::get('search', [PolicyController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [PolicyController::class, 'search_results'])->name('search_results');
        });

        // balance
        Route::group(['prefix' => 'balance', 'as' => 'balance.'], function () {
            Route::get('list', [BalanceController::class, 'list'])->name('list');
            Route::get('table', [BalanceController::class, 'table'])->name('table');
            Route::post('store', [BalanceController::class, 'store'])->name('store');
            Route::get('form', [BalanceController::class, 'form'])->name('form');
            Route::get('edit/{id}', [BalanceController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [BalanceController::class, 'update'])->name('update');
            Route::post('delete/{id}', [BalanceController::class, 'delete'])->name('delete');
            Route::get('search', [BalanceController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [BalanceController::class, 'search_results'])->name('search_results');
        });
    }
);
