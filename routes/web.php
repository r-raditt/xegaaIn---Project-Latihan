<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('users/datatables', [UserController::class, 'datatables'])->name('users.datatables');
Route::resource('users', UserController::class);
