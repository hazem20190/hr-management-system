<?php
 
use App\Http\Controllers\employee\BranchController; 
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
    }
);
