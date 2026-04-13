<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;

/*
|------------------------------------------------------------------
| HALAMAN AWAL
|------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|------------------------------------------------------------------
| DASHBOARD (REDIRECT ROLE)
|------------------------------------------------------------------
*/
Route::get('/dashboard', function () {

    if (auth()->user()->role == 'admin') {
        return redirect()->route('books.index');
    }

    if (auth()->user()->role == 'peminjam') {
        return view('peminjam.dashboard');
    }

    return view('dashboard');

})->middleware(['auth'])->name('dashboard');

/*
|------------------------------------------------------------------
| ADMIN
|------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::resource('books', BookController::class);

});

/*
|------------------------------------------------------------------
| PEMINJAM
|------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:peminjam'])->group(function () {

    Route::get('/pinjam/{id}', [BorrowingController::class, 'pinjam'])->name('pinjam');
    Route::get('/kembali/{id}', [BorrowingController::class, 'kembalikan'])->name('kembali');

});

/*
|------------------------------------------------------------------
| PROFILE
|------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';