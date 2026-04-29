<?php
 
use App\Http\Controllers\Settings\GeneralSettingsController;
use App\Http\Controllers\system_setup\LanguageController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::get('lang/{locale}', [LanguageController::class, 'change_lang'])->name('lang');
 



Route::get('settings/decimals', [GeneralSettingsController::class, 'decimals'])->name('get_decimals');
