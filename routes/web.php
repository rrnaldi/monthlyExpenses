<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\MonthlyBalanceController;

Route::get('/', function () {
    if (Auth::check()) {
        // Jika sudah login, ke dashboard
        return redirect('/dashboard');
    }
    // Jika belum login, ke login
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard.index');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/saldo/create', [MonthlyBalanceController::class, 'create'])->name('saldo.create');
    Route::post('/saldo', [MonthlyBalanceController::class, 'store'])->name('saldo.store');

    Route::get('/pemasukan/create', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/pemasukan', [TransactionController::class, 'store'])->name('transactions.store');

        // Pengeluaran
    Route::get('/pengeluaran/create', [TransactionController::class, 'createExpense'])->name('transactions.createExpense');
    Route::post('/pengeluaran', [TransactionController::class, 'storeExpense'])->name('transactions.storeExpense');

});

require __DIR__.'/auth.php';
