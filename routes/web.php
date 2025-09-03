<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/send-email', [App\Http\Controllers\IndexController::class, 'sendEmail']);
