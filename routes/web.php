<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\studentController;

Route::get('/', function () {
    return view('welcome');
});
//route for index page
Route::get('/index', [studentController::class, 'index'])->name('students.index');
//route for create page
Route::get('/create', [studentController::class, 'create'])->name('create');
//route for storing
Route::post('/store', [studentController::class,'store'])->name('store');
//route for deleting
Route::delete('/delete/{id}', [studentController::class,'destroy'])->name('delete');
//route for editing
Route::get('/edit/{id}', [studentController::class,'edit'])->name('edit');
//update
Route::put('/update/{id}', [studentController::class,'update'])->name('update');