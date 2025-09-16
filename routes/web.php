<?php

use App\Http\Controllers\FormController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman welcome (daftar barang, bisa tanpa login)
Route::get('/', [AlatController::class, 'welcome'])->name('welcome');
Route::get('/welcome', [AlatController::class, 'welcome']); // alias, tanpa name

// Minjem (Form) – ga usah login pun jadi 
Route::get('/form', [FormController::class, 'index'])->name('form.index');
Route::get('/form/{id}/create', [FormController::class, 'create'])->name('form.create');
Route::post('/form', [FormController::class, 'store'])->name('form.store');

//  route untuk approve & decline
Route::post('/form/{id}/approve', [FormController::class, 'approve'])->name('form.approve');
Route::post('/form/{id}/decline', [FormController::class, 'decline'])->name('form.decline');
// Hapus peminjaman
Route::delete('/form/{id}', [FormController::class, 'destroy'])->name('form.destroy');
Route::delete('/form', [FormController::class, 'destroyAll'])->name('form.destroyAll');


// Dashboard & fitur lain (BUTUH LOGIN)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [AlatController::class, 'index'])->name('dashboard');

    // Resource full untuk Alat
    Route::resource('alat', AlatController::class);

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
