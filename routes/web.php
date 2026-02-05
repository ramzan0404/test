<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TestController;

Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
Route::post('/students', [StudentController::class, 'store'])->name('students.store');
Route::get('/students/{id}/edit', [StudentController::class, 'edit'])->name('students.edit');
Route::put('/students/{id}', [StudentController::class, 'update'])->name('students.update');
Route::delete('/students/{id}', [StudentController::class, 'destroy'])->name('students.destroy');


Route::view('/user-form','test.add-user');
Route::POST('/add-user', [UserController::class, 'addUser']);

Route::GET('/user-api-test', [UserController::class, 'apiTest']);
Route::GET('/users', [UserController::class, 'queries']);

Route::GET('/model-test',[TestController::class, 'modelQuery']);
