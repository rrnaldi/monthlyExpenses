@extends('layout.main')

@section('title', 'Tambah Pengeluaran')

@section('content')
 <div class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold mb-4">Tambah Pengeluaran (Bulan {{ $monthlyBalance->bulan }})</h2>

        <form action="{{ route('transactions.storeExpense') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700">Tanggal</label>
                <input type="date" name="tanggal" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Jumlah</label>
                <input type="number" name="jumlah" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Keterangan</label>
                <input type="text" name="keterangan" class="w-full border rounded p-2">
            </div>

           {{-- Tombol --}}
        <div class="flex justify-end space-x-2">
            <a href="{{ route('dashboard.index') }}" 
               class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">Batal</a>
            <button type="submit" 
                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Simpan</button>
        </div>
        </form>
    </div>
@endsection
