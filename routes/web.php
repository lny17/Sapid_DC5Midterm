<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClothController;
use App\Http\Controllers\ProfileController;
use Inertia\Inertia;


Route::get('/', function () {
    return Inertia::render('Landing');
})->name('landing');

Route::get('/products', function () {
    return Inertia::render('Products');
})->name('products');


Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    Route::get('/clothes', [ClothController::class, 'index'])->name('clothes.index');
    Route::get('/clothes/create', [ClothController::class, 'create'])->name('clothes.create');
    Route::post('/clothes', [ClothController::class, 'store'])->name('clothes.store');
});


require __DIR__.'/auth.php';
