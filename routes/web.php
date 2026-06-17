<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});



// Route::resource('home', HomeController::class);





Route::get('/home',[HomeController::class, 'home'])->name('home');
Route::get('/home/create',[HomeController::class, 'create'])->name('home.create');
Route::post('/home',[HomeController::class, 'store'])->name('home.store');
Route::get('/home/{home}',[HomeController::class, 'show'])->name('home.show');
Route::get('/home/{home}/edit',[HomeController::class, 'edit'])->name('home.edit');
Route::put('/home/{home}',[HomeController::class, 'update'])->name('home.update');
Route::delete('/home/{home}',[HomeController::class, 'destroy'])->name('home.destroy');
