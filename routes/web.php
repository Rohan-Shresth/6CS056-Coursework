<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Organize future protected routes by application area.
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    // Add administrator routes when the module is implemented.
});

Route::middleware('auth')->prefix('member')->name('member.')->group(function () {
    // Add member routes when the module is implemented.
});
