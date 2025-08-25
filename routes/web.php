<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::view('add-user','add-user');
Route::view('edit-user','edit-user');
Route::view('users-list','list-users');

Route::post("adduser",[UserController::class,'addUser']);
Route::get("list",[UserController::class,'showUsers']);
Route::get('/edit/{id}', [UserController::class, 'editUser']);
Route::post('/update/{id}', [UserController::class, 'updateUser']);
Route::get('/delete/{id}', [UserController::class, 'deleteUser']);