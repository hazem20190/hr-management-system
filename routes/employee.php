<?php

use App\Http\Controllers\employee\BranchController;
use App\Http\Controllers\employee\DepartmentController;
use App\Http\Controllers\employee\DesignationController;
use App\Http\Controllers\employee\EmployeeController;
use App\Http\Controllers\employee\ShiftController;
use Illuminate\Support\Facades\Route;

Route::group(
    ['prefix' => 'employee_master', 'as' => 'employee_master.', 'middleware' => 'auth'],
    function () {

        // Menu
        Route::get('menu', function () {
            return view('employee.menu');
        })->name('menu');


        // branch
        Route::group(['prefix' => 'branch', 'as' => 'branch.'], function () {
            Route::get('list', [BranchController::class, 'list'])->name('list');
            Route::get('table', [BranchController::class, 'table'])->name('table');
            Route::post('store', [BranchController::class, 'store'])->name('store');
            Route::get('form', [BranchController::class, 'form'])->name('form');
            Route::get('edit/{id}', [BranchController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [BranchController::class, 'update'])->name('update');
            Route::post('delete/{id}', [BranchController::class, 'delete'])->name('delete');
            Route::get('search', [BranchController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [BranchController::class, 'search_results'])->name('search_results');
        });

        // department
        Route::group(['prefix' => 'department', 'as' => 'department.'], function () {
            Route::get('list', [DepartmentController::class, 'list'])->name('list');
            Route::get('table', [DepartmentController::class, 'table'])->name('table');
            Route::post('store', [DepartmentController::class, 'store'])->name('store');
            Route::get('form', [DepartmentController::class, 'form'])->name('form');
            Route::get('edit/{id}', [DepartmentController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [DepartmentController::class, 'update'])->name('update');
            Route::post('delete/{id}', [DepartmentController::class, 'delete'])->name('delete');
            Route::get('search', [DepartmentController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [DepartmentController::class, 'search_results'])->name('search_results');
        });

        // designation
        Route::group(['prefix' => 'designation', 'as' => 'designation.'], function () {
            Route::get('list', [DesignationController::class, 'list'])->name('list');
            Route::get('table', [DesignationController::class, 'table'])->name('table');
            Route::post('store', [DesignationController::class, 'store'])->name('store');
            Route::get('form', [DesignationController::class, 'form'])->name('form');
            Route::get('edit/{id}', [DesignationController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [DesignationController::class, 'update'])->name('update');
            Route::post('delete/{id}', [DesignationController::class, 'delete'])->name('delete');
            Route::get('search', [DesignationController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [DesignationController::class, 'search_results'])->name('search_results');
        });

        // shift
        Route::group(['prefix' => 'shift', 'as' => 'shift.'], function () {
            Route::get('list', [ShiftController::class, 'list'])->name('list');
            Route::get('table', [ShiftController::class, 'table'])->name('table');
            Route::post('store', [ShiftController::class, 'store'])->name('store');
            Route::get('form', [ShiftController::class, 'form'])->name('form');
            Route::get('edit/{id}', [ShiftController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [ShiftController::class, 'update'])->name('update');
            Route::post('delete/{id}', [ShiftController::class, 'delete'])->name('delete');
            Route::get('search', [ShiftController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [ShiftController::class, 'search_results'])->name('search_results');
        });

        // employee
        Route::group(['prefix' => 'employee', 'as' => 'employee.'], function () {
            Route::get('list', [EmployeeController::class, 'list'])->name('list');
            Route::get('table', [EmployeeController::class, 'table'])->name('table');
            Route::post('store', [EmployeeController::class, 'store'])->name('store');
            Route::get('form', [EmployeeController::class, 'form'])->name('form');
            Route::get('edit/{id}', [EmployeeController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [EmployeeController::class, 'update'])->name('update');
            Route::post('delete/{id}', [EmployeeController::class, 'delete'])->name('delete');
            Route::get('search', [EmployeeController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [EmployeeController::class, 'search_results'])->name('search_results');
        });
    }
);
