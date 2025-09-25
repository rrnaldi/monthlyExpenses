<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    if (Auth::check()) {
        // Jika sudah login, ke dashboard
        return redirect('/pengeluaran');
    }
    // Jika belum login, ke login
    return redirect()->route('login');
});

Route::get('/pengeluaran', function () {
    return view('pengeluaran.index');
})->middleware(['auth', 'verified'])->name('pengeluaran.index');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
