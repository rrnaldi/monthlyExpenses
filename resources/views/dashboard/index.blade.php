@extends('layout.main')

@section('title', 'Dashboard')

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Box Informasi Utama -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-8 bg-gradient-to-r from-blue-50 to-indigo-100 border-l-4 border-blue-500">
                    <!-- Greeting -->
                    <div class="mb-6">
                        <h1 class="text-3xl font-bold text-gray-800 mb-2">
                            Halo {{ Auth::user()->name ?? 'Renaldi' }}! 👋
                        </h1>
                        <h2 class="text-xl font-semibold text-gray-600">
                            {{ $saldoAktif ? 'Saldo Bulan ' . $namaBulan : 'Belum ada saldo aktif' }}
                        </h2>
                    </div>

                    <!-- Financial Information -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                       
                      <!-- Saldo -->
                        <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-green-500">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Saldo Aktif</p>
                                    <p class="text-2xl font-bold text-green-600">
                                        {{ $saldoAktif ? 'Rp ' . number_format($saldo, 0, ',', '.') : 'Belum ada saldo' }}
                                    </p>
                                </div>
                                <div class="p-3 bg-green-100 rounded-full">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1">
                                        </path>
                                    </svg>
                                </div>
                            </div>
                        </div>



                                            <!-- Pengeluaran -->
                        <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-red-500">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Pengeluaran</p>
                                    <p class="text-2xl font-bold text-red-600">
                                        Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                                    </p>
                                </div>
                                <div class="p-3 bg-red-100 rounded-full">
                                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 0h10a2 2 0 002-2v-3a2 2 0 00-2-2H9a2 2 0 00-2 2v3a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Sisa Saldo -->
                        <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-blue-500">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Sisa Saldo</p>
                                    <p class="text-2xl font-bold text-blue-600">
                                        Rp {{ number_format($saldo, 0, ',', '.') }}
                                    </p>
                                </div>
                                <div class="p-3 bg-blue-100 rounded-full">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>


                        <!-- Status -->
                        <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-emerald-500">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Status</p>
                                    <p class="text-lg font-bold text-emerald-600">Hebat!</p>
                                    <p class="text-sm text-emerald-500 font-medium">Masih Hemat</p>
                                </div>
                                <div class="p-3 bg-emerald-100 rounded-full">
                                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Summary Box -->
                    <div class="mt-8 bg-white p-6 rounded-lg shadow-md">
                        <div class="text-center">
                            <h3 class="text-lg font-semibold text-gray-800 mb-2"> Ringkasan Keuangan {{ $namaBulan }}</h3>
                            <div class="flex justify-center items-center space-x-8">
                                <div class="text-center">
                                    <p class="text-sm text-gray-600">Persentase Pengeluaran</p>
                                    <p class="text-2xl font-bold text-blue-600"> {{ $persentasePengeluaran }}%</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-sm text-gray-600">Penghematan</p>
                                    <p class="text-2xl font-bold text-green-600">{{ $penghematan }}%</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions (Optional) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
               <a href="{{ route('saldo.create') }}">
                    <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow">
                        <div class="text-center">
                            <div class="p-3 bg-blue-100 rounded-full w-12 h-12 mx-auto mb-4 flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                    </path>
                                </svg>
                            </div>
                            <h4 class="font-semibold text-gray-800 mb-2">Tambah Saldo Gaji</h4>
                            <p class="text-sm text-gray-600">Catat Saldo</p>
                        </div>
                    </div>
                </a>

                 <a href="{{ route('transactions.create') }}">
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow">
                    <div class="text-center">
                        <div class="p-3 bg-blue-100 rounded-full w-12 h-12 mx-auto mb-4 flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-gray-800 mb-2">Tambah Pemasukan</h4>
                        <p class="text-sm text-gray-600">Catat pemasukan baru</p>
                    </div>
                </div>
                </a>
                
                <a href="{{ route('transactions.createExpense') }}">
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow">
                    <div class="text-center">
                        <div class="p-3 bg-red-100 rounded-full w-12 h-12 mx-auto mb-4 flex items-center justify-center">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-gray-800 mb-2">Tambah Pengeluaran</h4>
                        <p class="text-sm text-gray-600">Catat pengeluaran baru</p>
                    </div>
                </div>
                </a>

                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow">
                    <div class="text-center">
                        <div class="p-3 bg-green-100 rounded-full w-12 h-12 mx-auto mb-4 flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-gray-800 mb-2">Lihat Laporan</h4>
                        <p class="text-sm text-gray-600">Detail laporan keuangan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection