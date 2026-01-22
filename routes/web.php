<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;



Route::view("register", 'register');

Route::post('register', [UserController::class, 'register']);

Route::view("registeradmin", 'registeradmin');

Route::post('registeradmin', [UserController::class, 'registeradmin']);

Route::view("loginuser", 'loginuser');

Route::post('loginuser', [UserController::class, 'loginuser']);

Route::get('/dashbord/{id}', [UserController::class, 'profileuser'])
    ->name('profileuser');

Route::view("loginadmin", 'loginadmin');

Route::post('loginadmin', [UserController::class, 'loginadmin']);

Route::get('/admin/dashboard', [UserController::class, 'adminDashboard'])
    ->name('admin.dashboard');

Route::get('/delete/{id}', [UserController::class, 'deleteuser'])
->name('deleteuser');

Route::get('/edit/{id}', [UserController::class, 'edituser'])
    ->name('edituser');

Route::put('/update/{id}', [UserController::class, 'updateuser'])
    ->name('updateuser');

Route::post('dashbord/logout', [UserController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return view('welcome');
});
