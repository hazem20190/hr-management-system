<?php

use App\Http\Controllers\Payroll\EmployeeSalaryController;
use App\Http\Controllers\Payroll\PayrollDetailController;
use App\Http\Controllers\Payroll\PayrollRunController;
use App\Http\Controllers\Payroll\PayslipController;
use App\Http\Controllers\Payroll\SalaryComponentController;
use Illuminate\Support\Facades\Route;

Route::group(
    ['prefix' => 'payroll', 'as' => 'payroll.', 'middleware' => 'auth'],
    function () {

        // Menu
        Route::get('menu', function () {
            return view('payroll.menu');
        })->name('menu');


        // salary_component
        Route::group(['prefix' => 'salary_component', 'as' => 'salary_component.'], function () {
            Route::get('list', [SalaryComponentController::class, 'list'])->name('list');
            Route::get('table', [SalaryComponentController::class, 'table'])->name('table');
            Route::post('store', [SalaryComponentController::class, 'store'])->name('store');
            Route::get('form', [SalaryComponentController::class, 'form'])->name('form');
            Route::get('edit/{id}', [SalaryComponentController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [SalaryComponentController::class, 'update'])->name('update');
            Route::post('delete/{id}', [SalaryComponentController::class, 'delete'])->name('delete');
            Route::get('search', [SalaryComponentController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [SalaryComponentController::class, 'search_results'])->name('search_results');
        });

        // employee_salary
        Route::group(['prefix' => 'employee_salary', 'as' => 'employee_salary.'], function () {
            Route::get('list', [EmployeeSalaryController::class, 'list'])->name('list');
            Route::get('table', [EmployeeSalaryController::class, 'table'])->name('table');
            Route::post('store', [EmployeeSalaryController::class, 'store'])->name('store');
            Route::get('form', [EmployeeSalaryController::class, 'form'])->name('form');
            Route::get('edit/{id}', [EmployeeSalaryController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [EmployeeSalaryController::class, 'update'])->name('update');
            Route::post('delete/{id}', [EmployeeSalaryController::class, 'delete'])->name('delete');
            Route::get('search', [EmployeeSalaryController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [EmployeeSalaryController::class, 'search_results'])->name('search_results');
        });

        // payroll_run
        Route::group(['prefix' => 'payroll_run', 'as' => 'payroll_run.'], function () {
            Route::get('list', [PayrollRunController::class, 'list'])->name('list');
            Route::get('table', [PayrollRunController::class, 'table'])->name('table');
            Route::post('store', [PayrollRunController::class, 'store'])->name('store');
            Route::get('form', [PayrollRunController::class, 'form'])->name('form');
            Route::get('edit/{id}', [PayrollRunController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [PayrollRunController::class, 'update'])->name('update');
            Route::post('delete/{id}', [PayrollRunController::class, 'delete'])->name('delete');
            Route::get('search', [PayrollRunController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [PayrollRunController::class, 'search_results'])->name('search_results');
        });

        // payroll_detail
        Route::group(['prefix' => 'payroll_detail', 'as' => 'payroll_detail.'], function () {
            Route::get('list/{id?}', [PayrollDetailController::class, 'list'])->name('list');
            Route::get('table', [PayrollDetailController::class, 'table'])->name('table');
            Route::post('store', [PayrollDetailController::class, 'store'])->name('store');
            Route::get('form', [PayrollDetailController::class, 'form'])->name('form');
            Route::get('edit/{id}', [PayrollDetailController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [PayrollDetailController::class, 'update'])->name('update');
            Route::post('delete/{id}', [PayrollDetailController::class, 'delete'])->name('delete');
            Route::get('search', [PayrollDetailController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [PayrollDetailController::class, 'search_results'])->name('search_results');
        });

        // payslip
        Route::group(['prefix' => 'payslip', 'as' => 'payslip.'], function () {
            Route::get('list/{month?}', [PayslipController::class, 'list'])->name('list');
            Route::get('table', [PayslipController::class, 'table'])->name('table');
            Route::post('store', [PayslipController::class, 'store'])->name('store');
            Route::get('form', [PayslipController::class, 'form'])->name('form');
            Route::get('edit/{id}', [PayslipController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [PayslipController::class, 'update'])->name('update');
            Route::post('update_status/{id}', [PayslipController::class, 'update_status'])->name('update_status');
            Route::post('delete/{id}', [PayslipController::class, 'delete'])->name('delete');
            Route::get('search', [PayslipController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [PayslipController::class, 'search_results'])->name('search_results');
        });
    }
);