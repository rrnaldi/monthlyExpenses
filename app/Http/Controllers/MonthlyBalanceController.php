<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MonthlyBalance;
use Illuminate\Support\Facades\Auth;

class MonthlyBalanceController extends Controller
{

    // Form tambah saldo
    public function create()
    {
        return view('saldo.create');
    }

    // Simpan saldo baru
    public function store(Request $request)
    {
        $request->validate([
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer',
            'saldo_awal' => 'required|numeric|min:0',
        ]);

        MonthlyBalance::create([
            'user_id' => Auth::id(),
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'saldo_awal' => $request->saldo_awal,
            'saldo_akhir' => $request->saldo_awal, // default awal = saldo_awal
            'status' => 'aktif',
        ]);

        return redirect()->route('dashboard.index')->with('success', 'Saldo awal berhasil ditambahkan!');
    }
}
