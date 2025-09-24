@extends('layout.main')

@section('content')
    <!-- Header Section -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Halo Renaldi</h1>
        <p class="text-lg text-gray-600">Saldo Bulan September 2025</p>
    </div>

    <!-- Financial Summary Card -->
    <div class="bg-white shadow-sm rounded-lg p-6 mb-8 border border-gray-200">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Pemasukan -->
            <div class="text-center md:text-left">
                <p class="text-sm text-gray-600 mb-1">Pemasukan:</p>
                <p class="text-xl font-semibold text-green-600">Rp 3.000.000</p>
            </div>
            
            <!-- Pengeluaran -->
            <div class="text-center md:text-left">
                <p class="text-sm text-gray-600 mb-1">Pengeluaran:</p>
                <p class="text-xl font-semibold text-red-600">Rp 2.000.000</p>
            </div>
            
            <!-- Sisa Saldo -->
            <div class="text-center md:text-left">
                <p class="text-sm text-gray-600 mb-1">Sisa Saldo:</p>
                <p class="text-xl font-semibold text-blue-600">Rp 1.000.000</p>
            </div>
        </div>
        
        <!-- Status -->
        <div class="mt-4 pt-4 border-t border-gray-200">
            <div class="flex items-center">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Status: Hebat Masih Hemat
                </span>
            </div>
        </div>
    </div>

     <!-- Action Menu -->
<!-- Action Menu -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
    <!-- Transaksi Baru -->
    <a href="{{ url('/transaksi-baru') }}" 
       class="flex items-center p-6 bg-white rounded-lg shadow hover:shadow-md border border-gray-200 transition">
        <!-- Icon -->
        <svg xmlns="http://www.w3.org/2000/svg" 
         width="40" height="40" 
             class="w-10 h-10 flex-shrink-0 text-blue-600 mr-3" 
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M12 4v16m8-8H4"/>
        </svg>
        <!-- Text -->
        <span class="font-medium text-gray-800 text-lg">Transaksi Baru</span>
    </a>

    <!-- Statistik -->
    <a href="{{ url('/statistik') }}" 
       class="flex items-center p-6 bg-white rounded-lg shadow hover:shadow-md border border-gray-200 transition">
        <svg xmlns="http://www.w3.org/2000/svg" 
         width="40" height="40" 
             class="w-10 h-10 flex-shrink-0 text-green-600 mr-3" 
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M3 10h4v11H3V10zm7-6h4v17h-4V4zm7 8h4v9h-4v-9z"/>
        </svg>
        <span class="font-medium text-gray-800 text-lg">Statistik</span>
    </a>

    <!-- Riwayat Transaksi -->
    <a href="{{ url('/riwayat') }}" 
       class="flex items-center p-6 bg-white rounded-lg shadow hover:shadow-md border border-gray-200 transition">
        <svg xmlns="http://www.w3.org/2000/svg" 
         width="40" height="40" 
             class="w-10 h-10 flex-shrink-0 text-yellow-600 mr-3" 
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span class="font-medium text-gray-800 text-lg">Riwayat Transaksi</span>
    </a>
</div>



@endsection