<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/book', function () {
    return view('book');
})->middleware(['auth', 'verified'])->name('book');
Route::get('/bookings', [BookingController::class, 'index'])->middleware(['auth', 'verified'])->name('bookings');
Route::get('/guests', [GuestController::class, 'index'])->middleware(['auth', 'verified'])->name('guests');
Route::get('/payments', function () {
    return view('payments');
})->middleware(['auth', 'verified'])->name('payments');
Route::get('/rooms', function () {
    return view('rooms');
})->middleware(['auth', 'verified'])->name('rooms');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/add', [GuestController::class, 'store']);
require __DIR__ . '/auth.php';
