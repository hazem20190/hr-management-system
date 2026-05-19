<?php

use App\Http\Controllers\organization_structure\AnnouncementController;
use App\Http\Controllers\organization_structure\AwardTypeController;
use App\Http\Controllers\organization_structure\DocumentTypeController;
use App\Http\Controllers\organization_structure\HolidayController;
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

        // document_type
        Route::group(['prefix' => 'document_type', 'as' => 'document_type.'], function () {
            Route::get('list', [DocumentTypeController::class, 'list'])->name('list');
            Route::get('table', [DocumentTypeController::class, 'table'])->name('table');
            Route::post('store', [DocumentTypeController::class, 'store'])->name('store');
            Route::get('form', [DocumentTypeController::class, 'form'])->name('form');
            Route::get('edit/{id}', [DocumentTypeController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [DocumentTypeController::class, 'update'])->name('update');
            Route::post('delete/{id}', [DocumentTypeController::class, 'delete'])->name('delete');
            Route::get('search', [DocumentTypeController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [DocumentTypeController::class, 'search_results'])->name('search_results');
        });

        // holiday
        Route::group(['prefix' => 'holiday', 'as' => 'holiday.'], function () {
            Route::get('list', [HolidayController::class, 'list'])->name('list');
            Route::get('table', [HolidayController::class, 'table'])->name('table');
            Route::post('store', [HolidayController::class, 'store'])->name('store');
            Route::get('form', [HolidayController::class, 'form'])->name('form');
            Route::get('edit/{id}', [HolidayController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [HolidayController::class, 'update'])->name('update');
            Route::post('delete/{id}', [HolidayController::class, 'delete'])->name('delete');
            Route::get('search', [HolidayController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [HolidayController::class, 'search_results'])->name('search_results');
        });

        // announcement
        Route::group(['prefix' => 'announcement', 'as' => 'announcement.'], function () {
            Route::get('list', [AnnouncementController::class, 'list'])->name('list');
            Route::get('table', [AnnouncementController::class, 'table'])->name('table');
            Route::post('store', [AnnouncementController::class, 'store'])->name('store');
            Route::get('form', [AnnouncementController::class, 'form'])->name('form');
            Route::get('edit/{id}', [AnnouncementController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [AnnouncementController::class, 'update'])->name('update');
            Route::post('delete/{id}', [AnnouncementController::class, 'delete'])->name('delete');
            Route::get('search', [AnnouncementController::class, 'search_form'])->name('search_form');
            Route::get('search-results', [AnnouncementController::class, 'search_results'])->name('search_results');
        });
    }
);
