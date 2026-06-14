<?php

use App\Http\Controllers\attendance\AttendnceRecordController;
use App\Http\Controllers\attendance\BiometricController;
use App\Http\Controllers\attendance\PolicyController;
use App\Http\Controllers\attendance\RegularizationController;
use App\Http\Controllers\attendance\TimesheetController;
use Illuminate\Support\Facades\Route;

Route::group(
    ['prefix' => 'attendance', 'as' => 'attendance.', 'middleware' => 'auth'],
    function () {

        // Menu
        Route::get('menu', function () {
            return view('attendance.menu');
        })->name('menu');


        // timesheet
        Route::group(['prefix' => 'timesheet', 'as' => 'timesheet.'], function () {
            Route::get('list', [TimesheetController::class, 'list'])->name('list');
            Route::get('table', [TimesheetController::class, 'table'])->name('table');
            Route::post('store', [TimesheetController::class, 'store'])->name('store');
            Route::get('form', [TimesheetController::class, 'form'])->name('form');
            Route::get('edit/{id}', [TimesheetController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [TimesheetController::class, 'update'])->name('update');
            Route::post('delete/{id}', [TimesheetController::class, 'delete'])->name('delete');
            Route::get('search', [TimesheetController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [TimesheetController::class, 'search_results'])->name('search_results');
        });

        // biometric
        Route::group(['prefix' => 'biometric', 'as' => 'biometric.'], function () {
            Route::get('list', [BiometricController::class, 'list'])->name('list');
            Route::get('table', [BiometricController::class, 'table'])->name('table');
            Route::post('store', [BiometricController::class, 'store'])->name('store');
            Route::get('form', [BiometricController::class, 'form'])->name('form');
            Route::get('edit/{id}', [BiometricController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [BiometricController::class, 'update'])->name('update');
            Route::post('delete/{id}', [BiometricController::class, 'delete'])->name('delete');
            Route::get('search', [BiometricController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [BiometricController::class, 'search_results'])->name('search_results');
        });

        // regularization
        Route::group(['prefix' => 'regularization', 'as' => 'regularization.'], function () {
            Route::get('list', [RegularizationController::class, 'list'])->name('list');
            Route::get('table', [RegularizationController::class, 'table'])->name('table');
            Route::post('store', [RegularizationController::class, 'store'])->name('store');
            Route::get('form', [RegularizationController::class, 'form'])->name('form');
            Route::get('edit/{id}', [RegularizationController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [RegularizationController::class, 'update'])->name('update');
            Route::post('change_status/{id}', [RegularizationController::class, 'change_status'])->name('change_status');
            Route::post('delete/{id}', [RegularizationController::class, 'delete'])->name('delete');
            Route::get('search', [RegularizationController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [RegularizationController::class, 'search_results'])->name('search_results');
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

        // attendance_record
        Route::group(['prefix' => 'attendance_record', 'as' => 'attendance_record.'], function () {
            Route::get('list', [AttendnceRecordController::class, 'list'])->name('list');
            Route::get('table', [AttendnceRecordController::class, 'table'])->name('table');
            Route::post('store', [AttendnceRecordController::class, 'store'])->name('store');
            Route::get('form', [AttendnceRecordController::class, 'form'])->name('form');
            Route::get('edit/{id}', [AttendnceRecordController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [AttendnceRecordController::class, 'update'])->name('update');
            Route::post('delete/{id}', [AttendnceRecordController::class, 'delete'])->name('delete');
            Route::get('search', [AttendnceRecordController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [AttendnceRecordController::class, 'search_results'])->name('search_results');
        });
    }
);