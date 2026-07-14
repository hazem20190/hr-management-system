<?php

use Illuminate\Support\Facades\Route;

Route::group(
    ['prefix' => 'docs', 'as' => 'docs.', 'middleware' => 'auth'],
    function () {


        // employee-master
        Route::view('employee-master', 'docs.employee_master')->name('employee-master');

        // attendance
        Route::view('attendance', 'docs.attendance')->name('attendance');

        // leave
        Route::view('leave', 'docs.leave')->name('leave');

        // employee lifecycle
        Route::view('lifecycle', 'docs.lifecycle')->name('lifecycle');

        // organization structure
        Route::view('organization', 'docs.organization')->name('organization');

        // performance
        Route::view('performance', 'docs.performance')->name('performance');

        // recruitment
        Route::view('recruitment', 'docs.recruitment')->name('recruitment');
    }
);
