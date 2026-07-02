<?php

use App\Http\Controllers\Api\RedirectController;
use Illuminate\Support\Facades\Route;

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/shortenerList', function () {
    return view('shortenerList');
})->name('shortenerList');

Route::get('/{short_code}', RedirectController::class)
    ->where('short_code', '[A-Za-z0-9]{1,10}')
    ->name('redirect');
