<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;


Route::get('/', function () {
    return redirect('/users');
});

Route::get('/users',[UserController::class,'index']);
Route::get('/users/show/{id}', [UserController::class, 'show']);
Route::get('/users/list',[UserController::class,'list']);
Route::post('/users/store',[UserController::class,'store']);
Route::get('/users/hobbies/{hobby}',[UserController::class,'usersByHobby']);
Route::get('/users/edit/{id}',[UserController::class,'edit']);
Route::post('/users/update/{id}',[UserController::class,'update']);
Route::delete('/users/delete/{id}',[UserController::class,'delete']);
Route::get('/users/reading',[UserController::class,'readingUsers']);

