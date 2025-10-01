<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MonthlyBalance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bulan',
        'tahun',
        'saldo_awal',
        'saldo_akhir',
        'status',
    ];

    // Relasi ke transaksi (nanti kita buat tabel transactions)
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
