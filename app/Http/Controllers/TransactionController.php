<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\MonthlyBalance;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function create()
    {
        // Ambil bulan aktif (misalnya saldo terakhir yang dibuat)
        $monthlyBalance = MonthlyBalance::latest()->first();

        if (!$monthlyBalance) {
            return redirect()->route('monthly_balances.create')
                ->with('error', 'Silakan buat saldo awal dulu.');
        }

        return view('transactions.create_income', compact('monthlyBalance'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'jumlah' => 'required|numeric',
            'keterangan' => 'nullable|string',
        ]);

        $monthlyBalance = MonthlyBalance::latest()->first();

       Transaction::create([
            'user_id' => Auth::id(), // tambahkan ini
            'monthly_balance_id' => $monthlyBalance->id,
            'tanggal' => $request->tanggal,
            'jumlah' => $request->jumlah,
            'keterangan' => $request->keterangan,
            'jenis' => 'pemasukan',
        ]);

        return redirect()->route('dashboard.index')->with('success', 'Pemasukan berhasil ditambahkan.');
    }

    public function createExpense()
{
    $monthlyBalance = MonthlyBalance::latest()->first();

    if (!$monthlyBalance) {
        return redirect()->route('monthly_balances.create')
            ->with('error', 'Silakan buat saldo awal dulu.');
    }

    return view('transactions.create_outcome', compact('monthlyBalance'));
}

public function storeExpense(Request $request)
{
    $request->validate([
        'tanggal' => 'required|date',
        'jumlah' => 'required|numeric',
        'keterangan' => 'nullable|string',
    ]);

    $monthlyBalance = MonthlyBalance::latest()->first();

    Transaction::create([
        'user_id' => Auth::id(),
        'monthly_balance_id' => $monthlyBalance->id,
        'tanggal' => $request->tanggal,
        'jumlah' => $request->jumlah,
        'keterangan' => $request->keterangan,
        'jenis' => 'pengeluaran', // bedanya di sini
    ]);

    return redirect()->route('dashboard.index')->with('success', 'Pengeluaran berhasil ditambahkan.');
}

}

