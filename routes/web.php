<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

Route::get('/', function () {
    return view('welcome');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [TodoController::class, 'index'])->name('dashboard');
    Route::post('/lists', [TodoController::class, 'storeList'])->name('lists.store');
    Route::post('/tasks', [TodoController::class, 'storeTask'])->name('tasks.store');
    Route::patch('/tasks/{task}/toggle', [TodoController::class, 'toggleTask'])->name('tasks.toggle');
});

require __DIR__.'/auth.php';
