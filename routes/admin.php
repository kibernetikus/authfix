<?php

use Azuriom\Plugin\AuthFix\Controllers\Admin\SettingsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Loaded by the plugin RouteServiceProvider with the "admin-access" middleware,
| the "/admin/authfix" prefix and the "authfix.admin." route name prefix.
|
*/

Route::middleware('can:authfix.admin')->group(function () {
    Route::get('/', [SettingsController::class, 'show'])->name('settings');
    Route::post('/', [SettingsController::class, 'save'])->name('settings.save');
});
