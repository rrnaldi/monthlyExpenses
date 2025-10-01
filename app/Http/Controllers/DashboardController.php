<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\MonthlyBalance;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
   public function index()
{
   $saldoAktif = MonthlyBalance::where('user_id', Auth::id())
        ->where('status', 'aktif')
        ->first();

    $saldo = 0;
    $namaBulan = null;
    $totalPemasukan = 0;
    $totalPengeluaran = 0;
    $persentasePengeluaran = 0;
    $penghematan = 0;

    if ($saldoAktif) {
        $totalPemasukan = $saldoAktif->transactions()
            ->where('jenis', 'pemasukan')
            ->sum('jumlah');

        $totalPengeluaran = $saldoAktif->transactions()
            ->where('jenis', 'pengeluaran')
            ->sum('jumlah');

        $saldo = $saldoAktif->saldo_awal + $totalPemasukan - $totalPengeluaran;

        $totalDana = $saldoAktif->saldo_awal + $totalPemasukan;

        if ($totalDana > 0) {
            $persentasePengeluaran = round(($totalPengeluaran / $totalDana) * 100, 2);
            $penghematan = 100 - $persentasePengeluaran;
        }

        $namaBulan = Carbon::createFromDate($saldoAktif->tahun, $saldoAktif->bulan, 1)
            ->translatedFormat('F Y'); 
    }

    return view('dashboard.index', compact(
        'saldoAktif',
        'saldo',
        'namaBulan',
        'totalPemasukan',
        'totalPengeluaran',
        'persentasePengeluaran',
        'penghematan'
    ));
}

}