<?php

use App\Http\Controllers\GuruController;
use App\Models\Guru;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/data-guru', function () {
    $gurus = Guru::all();
    return view('data-guru', compact('gurus'));
})->name('data-guru');

Route::get('/about', function () {
    return view('about');
})->name('about');

// Halaman Admin (Wajib Login)
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::resource('guru', GuruController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
require __DIR__.'/auth.php';