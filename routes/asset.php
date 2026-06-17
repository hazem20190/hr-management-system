<?php

use App\Http\Controllers\Asset\AssetController;
use App\Http\Controllers\Asset\AssetDetailController;
use App\Http\Controllers\Asset\AssetTypeController;
use App\Http\Controllers\Asset\DashboardController;
use App\Http\Controllers\Asset\DepreciationController;
use Illuminate\Support\Facades\Route;

Route::group(
    ['prefix' => 'asset', 'as' => 'asset.', 'middleware' => 'auth'],
    function () {

        // Menu
        Route::get('menu', function () {
            return view('asset.menu');
        })->name('menu');


        // asset_type
        Route::group(['prefix' => 'asset_type', 'as' => 'asset_type.'], function () {
            Route::get('list', [AssetTypeController::class, 'list'])->name('list');
            Route::get('table', [AssetTypeController::class, 'table'])->name('table');
            Route::post('store', [AssetTypeController::class, 'store'])->name('store');
            Route::get('form', [AssetTypeController::class, 'form'])->name('form');
            Route::get('edit/{id}', [AssetTypeController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [AssetTypeController::class, 'update'])->name('update');
            Route::post('delete/{id}', [AssetTypeController::class, 'delete'])->name('delete');
            Route::get('search', [AssetTypeController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [AssetTypeController::class, 'search_results'])->name('search_results');
        });

        // asset
        Route::group(['prefix' => 'asset', 'as' => 'asset.'], function () {
            Route::get('list', [AssetController::class, 'list'])->name('list');
            Route::get('table', [AssetController::class, 'table'])->name('table');
            Route::post('store', [AssetController::class, 'store'])->name('store');
            Route::get('form', [AssetController::class, 'form'])->name('form');
            Route::get('edit/{id}', [AssetController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [AssetController::class, 'update'])->name('update');
            Route::post('delete/{id}', [AssetController::class, 'delete'])->name('delete');
            Route::get('search', [AssetController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [AssetController::class, 'search_results'])->name('search_results');
            Route::get('assign-form', [AssetController::class, 'assignForm'])->name('assign_form');
            Route::post('assign-asset/{asset_id}', [AssetController::class, 'assignAsset'])->name('assign_asset');
            Route::get('return-form', [AssetController::class, 'returnForm'])->name('return_form');
            Route::post('return-asset/{asset_id}', [AssetController::class, 'returnAsset'])->name('return_asset');
            Route::get('maintenance-form', [AssetController::class, 'maintenanceForm'])->name('maintenance_form');
            Route::post('maintenance-asset/{asset_id}', [AssetController::class, 'maintenanceAsset'])->name('maintenance_asset');
            Route::post('return-maintenance/{asset_id}', [AssetController::class, 'returnMaintenance'])->name('return_maintenance');
        });

        // asset_detail
        Route::group(['prefix' => 'asset_detail', 'as' => 'asset_detail.'], function () {
            Route::get('list', [AssetDetailController::class, 'list'])->name('list');
            Route::get('table', [AssetDetailController::class, 'table'])->name('table');
            Route::post('store', [AssetDetailController::class, 'store'])->name('store');
            Route::get('form', [AssetDetailController::class, 'form'])->name('form');
            Route::get('edit/{id}', [AssetDetailController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [AssetDetailController::class, 'update'])->name('update');
            Route::post('delete/{id}', [AssetDetailController::class, 'delete'])->name('delete');
            Route::get('search', [AssetDetailController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [AssetDetailController::class, 'search_results'])->name('search_results');
        });

        // depreciation
        Route::group(['prefix' => 'depreciation', 'as' => 'depreciation.'], function () {
            Route::get('list', [DepreciationController::class, 'list'])->name('list');
            Route::get('table', [DepreciationController::class, 'table'])->name('table');
            Route::post('store', [DepreciationController::class, 'store'])->name('store');
            Route::get('form', [DepreciationController::class, 'form'])->name('form');
            Route::get('edit/{id}', [DepreciationController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [DepreciationController::class, 'update'])->name('update');
            Route::post('delete/{id}', [DepreciationController::class, 'delete'])->name('delete');
            Route::get('search', [DepreciationController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [DepreciationController::class, 'search_results'])->name('search_results');
        });

        // dashboard
        Route::group(['prefix' => 'dashboard', 'as' => 'dashboard.'], function () {
            Route::get('list', [DashboardController::class, 'list'])->name('list');
            Route::get('table', [DashboardController::class, 'table'])->name('table');
            Route::post('store', [DashboardController::class, 'store'])->name('store');
            Route::get('form', [DashboardController::class, 'form'])->name('form');
            Route::get('edit/{id}', [DashboardController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [DashboardController::class, 'update'])->name('update');
            Route::post('delete/{id}', [DashboardController::class, 'delete'])->name('delete');
            Route::get('search', [DashboardController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [DashboardController::class, 'search_results'])->name('search_results');
        });
    }
);