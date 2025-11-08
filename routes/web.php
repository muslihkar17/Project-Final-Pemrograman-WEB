<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoanController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::post('/loans/store_1', [LoanController::class, 'store_1'])->name('loans.store_1');
Route::post('/loans/store_2', [LoanController::class, 'store_2'])->name('loans.store_2');
Route::post('/loans/store', [LoanController::class, 'store'])->name('loans.store');


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::resource('books', BookController::class);






require __DIR__.'/auth.php';
