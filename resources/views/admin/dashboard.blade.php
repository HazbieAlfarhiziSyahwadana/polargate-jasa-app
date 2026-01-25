@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<style>
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .page-load .animate-fade {
        animation: fadeIn 0.4s ease-out;
    }

    .page-load .animate-slide {
        animation: slideUp 0.5s ease-out;
        opacity: 0;
        animation-fill-mode: forwards;
    }

    .page-load .delay-100 { animation-delay: 0.1s; }
    .page-load .delay-200 { animation-delay: 0.2s; }
    .page-load .delay-300 { animation-delay: 0.3s; }
    .page-load .delay-400 { animation-delay: 0.4s; }

    .card {
        transition: box-shadow 0.3s ease, transform 0.3s ease;
    }

    .card:hover {
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        transform: translateY(-2px);
    }

    .stats-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .stats-card:hover {
        transform: scale(1.03);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
    }

    .item-row {
        transition: all 0.2s ease;
    }

    .item-row:hover {
        background-color: #f9fafb;
        transform: translateX(4px);
    }

    .progress-bar {
        transition: width 0.8s ease-in-out;
    }

    .trend-up {
        color: #10b981;
    }

    .trend-down {
        color: #ef4444;
    }

    .search-highlight {
        background-color: #fef3c7;
        padding: 2px 4px;
        border-radius: 3px;
        font-weight: 600;
    }

    kbd {
        background-color: #f3f4f6;
        border: 1px solid #d1d5db;
        border-radius: 4px;
        padding: 2px 6px;
        font-family: monospace;
        font-size: 0.75rem;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    }

    .search-input {
        transition: all 0.3s ease;
    }

    .search-input:focus {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
    }

    .chart-container {
        position: relative;
        height: 350px;
    }

    @media (max-width: 768px) {
        .overflow-x-auto {
            -webkit-overflow-scrolling: touch;
        }
        .chart-container {
            height: 300px;
        }
    }
</style>

<div class="mb-6 animate-fade">
    <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
    <p class="text-gray-600">Selamat datang, {{ Auth::user()->name }}! - Ringkasan lengkap bisnis Anda</p>
</div>

<!-- Stats Cards Utama -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-6">
    <!-- Total Pesanan -->
    <div class="card bg-gradient-to-br from-blue-500 to-blue-600 text-white stats-card animate-slide">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-sm font-medium">Total Pesanan</p>
                <p class="text-3xl font-bold mt-2">{{ $total_pesanan }}</p>
                <p class="text-blue-100 text-xs mt-1">Semua waktu</p>
            </div>
            <div class="bg-white bg-opacity-20 rounded-full p-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Total Client -->
    <div class="card bg-gradient-to-br from-green-500 to-green-600 text-white stats-card animate-slide delay-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-100 text-sm font-medium">Total Client</p>
                <p class="text-3xl font-bold mt-2">{{ $total_client }}</p>
                <p class="text-green-100 text-xs mt-1">Client terdaftar</p>
            </div>
            <div class="bg-white bg-opacity-20 rounded-full p-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Pesanan Aktif -->
    <div class="card bg-gradient-to-br from-yellow-500 to-yellow-600 text-white stats-card animate-slide delay-200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-yellow-100 text-sm font-medium">Pesanan Aktif</p>
                <p class="text-3xl font-bold mt-2">{{ $pesanan_aktif }}</p>
                <p class="text-yellow-100 text-xs mt-1">Dalam proses</p>
            </div>
            <div class="bg-white bg-opacity-20 rounded-full p-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Pendapatan Total -->
    <div class="card bg-gradient-to-br from-purple-500 to-purple-600 text-white stats-card animate-slide delay-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-100 text-sm font-medium">Pendapatan Total</p>
                <p class="text-2xl md:text-3xl font-bold mt-2">Rp {{ number_format($pendapatan_total, 0, ',', '.') }}</p>
                <p class="text-purple-100 text-xs mt-1">Dari invoice lunas</p>
            </div>
            <div class="bg-white bg-opacity-20 rounded-full p-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Grafik Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6 mb-6">
    <!-- Grafik Pesanan Selesai per Bulan -->
    <div class="card animate-slide delay-100">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-800">Pesanan Selesai per Bulan</h2>
            <div class="flex items-center gap-3">
                <select id="yearSelectPesanan" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                    @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                        <option value="{{ $y }}" {{ $y == date('Y') ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
            </div>
        </div>
        <div class="chart-container">
            <canvas id="pesananChart"></canvas>
        </div>
        <div class="mt-4 text-center text-sm text-gray-600">
            <span class="font-semibold" id="totalPesananYear">0</span> pesanan selesai di tahun <span id="selectedYear">{{ date('Y') }}</span>
        </div>
    </div>

    <!-- Grafik Pendapatan per Bulan -->
    <div class="card animate-slide delay-200">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-800">Pendapatan per Bulan</h2>
            <div class="flex items-center gap-3">
                <select id="yearSelectPendapatan" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 text-sm">
                    @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                        <option value="{{ $y }}" {{ $y == date('Y') ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
        <div class="chart-container">
            <canvas id="pendapatanChart"></canvas>
        </div>
        <div class="mt-4 text-center text-sm text-gray-600">
            Total: <span class="font-semibold text-green-600" id="totalPendapatanYear">Rp 0</span> di tahun <span id="selectedYearPendapatan">{{ date('Y') }}</span>
        </div>
    </div>
</div>

<!-- Statistik Keuangan -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6 mb-6">
    <!-- Pendapatan Bulan Ini -->
    <div class="card animate-slide delay-100">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-gray-800">Pendapatan Bulan Ini</h2>
            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
            </div>
        </div>
        <div class="text-center">
            <p class="text-3xl font-bold text-gray-800 mb-2">Rp {{ number_format($pendapatan_bulan_ini, 0, ',', '.') }}</p>
            <div class="flex items-center justify-center gap-2">
                @if($persentase_pertumbuhan >= 0)
                <svg class="w-4 h-4 trend-up" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                </svg>
                <span class="text-sm trend-up">+{{ number_format($persentase_pertumbuhan, 1) }}%</span>
                @else
                <svg class="w-4 h-4 trend-down" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                </svg>
                <span class="text-sm trend-down">{{ number_format($persentase_pertumbuhan, 1) }}%</span>
                @endif
                <span class="text-sm text-gray-500">vs bulan lalu</span>
            </div>
        </div>
    </div>

    <!-- Statistik DP -->
    <div class="card animate-slide delay-200">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-gray-800">DP</h2>
            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <div class="space-y-2">
            <div class="flex justify-between text-sm">
                <span>Total DP:</span>
                <span class="font-semibold">{{ $invoice_stats['dp']['total'] }} invoice</span>
            </div>
            <div class="flex justify-between text-sm">
                <span>Lunas:</span>
                <span class="font-semibold text-green-600">{{ $invoice_stats['dp']['lunas'] }} invoice</span>
            </div>
            <div class="flex justify-between text-sm">
                <span>Pending:</span>
                <span class="font-semibold text-yellow-600">{{ $invoice_stats['dp']['pending'] }} invoice</span>
            </div>
            <div class="flex justify-between text-sm font-bold">
                <span>Total Nilai:</span>
                <span>Rp {{ number_format($invoice_stats['dp']['total_amount'], 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Statistik Pelunasan -->
    <div class="card animate-slide delay-300">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-gray-800">Pelunasan</h2>
            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <div class="space-y-2">
            <div class="flex justify-between text-sm">
                <span>Total Pelunasan:</span>
                <span class="font-semibold">{{ $invoice_stats['pelunasan']['total'] }} invoice</span>
            </div>
            <div class="flex justify-between text-sm">
                <span>Lunas:</span>
                <span class="font-semibold text-green-600">{{ $invoice_stats['pelunasan']['lunas'] }} invoice</span>
            </div>
            <div class="flex justify-between text-sm">
                <span>Pending:</span>
                <span class="font-semibold text-yellow-600">{{ $invoice_stats['pelunasan']['pending'] }} invoice</span>
            </div>
            <div class="flex justify-between text-sm font-bold">
                <span>Total Nilai:</span>
                <span>Rp {{ number_format($invoice_stats['pelunasan']['total_amount'], 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>

<!-- Search Bar - Tepat di atas Pesanan & Invoice -->
<div class="mb-4">
    <div class="card">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <!-- Search Pesanan -->
            <div>
                <label for="searchPesanan" class="block text-sm font-medium text-gray-700 mb-2">
                    <svg class="w-4 h-4 inline mr-1 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Cari Pesanan
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input 
                        type="text" 
                        id="searchPesanan"
                        class="search-input w-full pl-10 pr-10 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none text-sm" 
                        placeholder="Cari kode pesanan, client, layanan..."
                        autocomplete="off"
                    >
                    <button type="button" id="clearPesanan" class="hidden absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <!-- Pesanan Search Info -->
                <div id="pesananSearchInfo" class="hidden mt-2 text-xs text-blue-600 bg-blue-50 px-3 py-2 rounded-lg">
                    <span class="font-semibold" id="pesananCount">0</span> pesanan ditemukan
                </div>
            </div>

            <!-- Search Invoice -->
            <div>
                <label for="searchInvoice" class="block text-sm font-medium text-gray-700 mb-2">
                    <svg class="w-4 h-4 inline mr-1 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Cari Invoice
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input 
                        type="text" 
                        id="searchInvoice"
                        class="search-input w-full pl-10 pr-10 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all outline-none text-sm" 
                        placeholder="Cari nomor invoice, client, pesanan..."
                        autocomplete="off"
                    >
                    <button type="button" id="clearInvoice" class="hidden absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <!-- Invoice Search Info -->
                <div id="invoiceSearchInfo" class="hidden mt-2 text-xs text-red-600 bg-red-50 px-3 py-2 rounded-lg">
                    <span class="font-semibold" id="invoiceCount">0</span> invoice ditemukan
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-200">
            <div class="flex gap-2">
                <button type="button" id="resetAllSearch" class="btn-secondary text-sm flex items-center gap-2 px-4 py-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Reset Semua
                </button>
            </div>
            <p class="text-xs text-gray-500">
                💡 Tips: Tekan <kbd class="px-2 py-1 bg-gray-100 rounded text-xs font-mono border border-gray-300">Ctrl + K</kbd> untuk pencarian pesanan, 
                <kbd class="px-2 py-1 bg-gray-100 rounded text-xs font-mono border border-gray-300">Ctrl + I</kbd> untuk invoice
            </p>
        </div>
    </div>
</div>

<!-- Grid Bawah -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6">
    <!-- Pesanan Terbaru -->
    <div class="card animate-slide delay-100">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-800">
                Pesanan Terbaru
                <span id="pesananSearchIndicator" class="hidden text-sm font-normal text-blue-600">(Hasil Pencarian)</span>
            </h2>
            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
        </div>
        <div class="space-y-3" id="pesananContainer">
            @forelse($pesanan_terbaru as $pesanan)
            <div class="pesanan-row flex items-center justify-between p-4 bg-gray-50 rounded-lg item-row"
                 data-kode="{{ strtolower($pesanan->kode_pesanan) }}"
                 data-client="{{ strtolower($pesanan->client->name) }}"
                 data-layanan="{{ strtolower($pesanan->layanan->nama_layanan) }}">
                <div class="flex-1">
                    <p class="font-semibold text-gray-800">{{ $pesanan->kode_pesanan }}</p>
                    <p class="text-sm text-gray-600">{{ $pesanan->client->name }}</p>
                    <p class="text-sm text-gray-500">{{ $pesanan->layanan->nama_layanan }}</p>
                </div>
                <div class="text-right">
                    <span class="badge-info text-xs">{{ $pesanan->status }}</span>
                    <p class="text-xs text-gray-500 mt-1">{{ $pesanan->created_at->diffForHumans() }}</p>
                </div>
            </div>
            @empty
            <div class="text-center py-8" id="pesananEmpty">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <p class="text-gray-500">Belum ada pesanan</p>
            </div>
            @endforelse
        </div>
        
        <!-- No Results for Pesanan -->
        <div id="pesananNoResults" class="hidden text-center py-8">
            <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <p class="text-gray-500 font-medium">Tidak ada pesanan yang cocok</p>
            <p class="text-gray-400 text-sm mt-1">Coba ubah kata kunci pencarian</p>
        </div>
        
        <a href="{{ route('admin.pesanan.index') }}" class="block text-center text-primary-600 hover:text-primary-700 font-medium mt-4 transition-colors">
            Lihat Semua Pesanan →
        </a>
    </div>

    <!-- Invoice Pending -->
    <div class="card animate-slide delay-200">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-800">
                Invoice Perlu Perhatian
                <span id="invoiceSearchIndicator" class="hidden text-sm font-normal text-red-600">(Hasil Pencarian)</span>
            </h2>
            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <div class="space-y-3" id="invoiceContainer">
            @forelse($invoice_pending as $invoice)
            <div class="invoice-row flex items-center justify-between p-4 bg-gray-50 rounded-lg item-row"
                 data-nomor="{{ strtolower($invoice->nomor_invoice) }}"
                 data-client="{{ strtolower($invoice->pesanan->client->name ?? '') }}"
                 data-pesanan="{{ strtolower($invoice->pesanan->kode_pesanan) }}">
                <div class="flex-1">
                    <p class="font-semibold text-gray-800">{{ $invoice->nomor_invoice }}</p>
                    <p class="text-sm text-gray-600">{{ $invoice->pesanan->client->name ?? 'N/A' }}</p>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="badge-{{ $invoice->tipe == 'DP' ? 'warning' : 'info' }} text-xs">
                            {{ $invoice->tipe }}
                        </span>
                        <span class="text-sm font-medium text-gray-800">
                            Rp {{ number_format($invoice->jumlah, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
                <div class="text-right">
                    @php
                        $hasPendingPayment = $invoice->pembayaran && $invoice->pembayaran->where('status', 'Menunggu Verifikasi')->count() > 0;
                    @endphp
                    
                    @if($hasPendingPayment)
                        <span class="badge-warning text-xs">Menunggu Verifikasi</span>
                        <p class="text-xs text-gray-500 mt-1">Bukti sudah diupload</p>
                    @else
                        <span class="badge-danger text-xs">Belum Dibayar</span>
                        <p class="text-xs text-gray-500 mt-1">{{ $invoice->created_at->diffForHumans() }}</p>
                    @endif
                </div>
            </div>
            @empty
            <div class="text-center py-8" id="invoiceEmpty">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-gray-500">Semua invoice sudah dibayar! 🎉</p>
            </div>
            @endforelse
        </div>
        
        <!-- No Results for Invoice -->
        <div id="invoiceNoResults" class="hidden text-center py-8">
            <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <p class="text-gray-500 font-medium">Tidak ada invoice yang cocok</p>
            <p class="text-gray-400 text-sm mt-1">Coba ubah kata kunci pencarian</p>
        </div>
        
        <div class="flex gap-2 mt-4">
            <a href="{{ route('admin.invoice.index') }}?status=Belum+Dibayar" class="flex-1 text-center text-primary-600 hover:text-primary-700 font-medium transition-colors">
                Lihat Invoice Pending →
            </a>
            <a href="{{ route('admin.pembayaran.pending') }}" class="flex-1 text-center text-orange-600 hover:text-orange-700 font-medium transition-colors">
                Verifikasi Pembayaran →
            </a>
        </div>
    </div>
</div>

<!-- Grid Ketiga -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6 mt-6">
    <!-- Layanan Populer -->
    <div class="card animate-slide delay-300">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-800">Layanan Paling Populer</h2>
            <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Layanan</th>
                        <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Pesanan</th>
                        <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Mulai</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($layanan_populer as $layanan)
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <td class="px-4 md:px-6 py-4 whitespace-nowrap">
                            <div class="font-medium text-gray-900">{{ $layanan->nama_layanan }}</div>
                        </td>
                        <td class="px-4 md:px-6 py-4 whitespace-nowrap">
                            <span class="badge-info">{{ $layanan->kategori }}</span>
                        </td>
                        <td class="px-4 md:px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $layanan->pesanan_count }} pesanan
                        </td>
                        <td class="px-4 md:px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                            Rp {{ number_format($layanan->harga_mulai, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center">
                            <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                            </svg>
                            <p class="text-gray-500">Belum ada data</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Top Clients -->
    <div class="card animate-slide delay-400">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-800">Top Clients</h2>
            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
        </div>
        <div class="space-y-3">
            @forelse($top_clients as $client)
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg item-row">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center">
                        <span class="text-primary-600 font-semibold text-sm">
                            {{ strtoupper(substr($client->name, 0, 1)) }}
                        </span>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">{{ $client->name }}</p>
                        <p class="text-sm text-gray-600">{{ $client->email }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm font-semibold text-gray-800">Rp {{ number_format($client->total_pembelian, 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-500">{{ $client->pesanan_count }} pesanan</p>
                </div>
            </div>
            @empty
            <div class="text-center py-8">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <p class="text-gray-500">Belum ada data client</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const isFirstLoad = !sessionStorage.getItem('dashboard_loaded');
        
        if (isFirstLoad) {
            document.body.classList.add('page-load');
            sessionStorage.setItem('dashboard_loaded', 'true');
            
            setTimeout(() => {
                document.body.classList.remove('page-load');
            }, 1000);
        }

        // ==========================================
        // 📊 CHART.JS CONFIGURATION
        // ==========================================
        
        let pesananChart, pendapatanChart;
        
        // Data untuk grafik (akan di-populate dari AJAX)
        const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        
        // Inisialisasi Chart Pesanan
        const ctxPesanan = document.getElementById('pesananChart').getContext('2d');
        pesananChart = new Chart(ctxPesanan, {
            type: 'bar',
            data: {
                labels: monthNames,
                datasets: [{
                    label: 'Pesanan Selesai',
                    data: Array(12).fill(0),
                    backgroundColor: 'rgba(59, 130, 246, 0.6)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 2,
                    borderRadius: 6,
                    barThickness: 'flex'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        titleFont: {
                            size: 14,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 13
                        },
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y + ' pesanan selesai';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            font: {
                                size: 11
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 11
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Inisialisasi Chart Pendapatan
        const ctxPendapatan = document.getElementById('pendapatanChart').getContext('2d');
        pendapatanChart = new Chart(ctxPendapatan, {
            type: 'line',
            data: {
                labels: monthNames,
                datasets: [{
                    label: 'Pendapatan',
                    data: Array(12).fill(0),
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    borderColor: 'rgba(16, 185, 129, 1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: 'rgba(16, 185, 129, 1)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        titleFont: {
                            size: 14,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 13
                        },
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                if (value >= 1000000) {
                                    return 'Rp ' + (value / 1000000).toFixed(1) + 'jt';
                                } else if (value >= 1000) {
                                    return 'Rp ' + (value / 1000).toFixed(0) + 'rb';
                                }
                                return 'Rp ' + value;
                            },
                            font: {
                                size: 11
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 11
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Fungsi untuk load data chart
        function loadChartData(year, type) {
            const url = type === 'pesanan' 
                ? `/admin/dashboard/chart-pesanan?year=${year}`
                : `/admin/dashboard/chart-pendapatan?year=${year}`;
            
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (type === 'pesanan') {
                        pesananChart.data.datasets[0].data = data.data;
                        pesananChart.update('active');
                        
                        const total = data.data.reduce((a, b) => a + b, 0);
                        document.getElementById('totalPesananYear').textContent = total;
                        document.getElementById('selectedYear').textContent = year;
                    } else {
                        pendapatanChart.data.datasets[0].data = data.data;
                        pendapatanChart.update('active');
                        
                        const total = data.data.reduce((a, b) => a + b, 0);
                        document.getElementById('totalPendapatanYear').textContent = 
                            'Rp ' + new Intl.NumberFormat('id-ID').format(total);
                        document.getElementById('selectedYearPendapatan').textContent = year;
                    }
                })
                .catch(error => {
                    console.error('Error loading chart data:', error);
                });
        }

        // Event listener untuk dropdown tahun
        document.getElementById('yearSelectPesanan').addEventListener('change', function() {
            loadChartData(this.value, 'pesanan');
        });

        document.getElementById('yearSelectPendapatan').addEventListener('change', function() {
            loadChartData(this.value, 'pendapatan');
        });

        // Load data awal
        const currentYear = new Date().getFullYear();
        loadChartData(currentYear, 'pesanan');
        loadChartData(currentYear, 'pendapatan');

        // ==========================================
        // 🔍 SEARCH FUNCTIONALITY (EXISTING CODE)
        // ==========================================
        
        // Search Inputs
        const searchPesanan = document.getElementById('searchPesanan');
        const searchInvoice = document.getElementById('searchInvoice');
        
        // Clear Buttons
        const clearPesanan = document.getElementById('clearPesanan');
        const clearInvoice = document.getElementById('clearInvoice');
        const resetAllButton = document.getElementById('resetAllSearch');
        
        // Search Info
        const pesananSearchInfo = document.getElementById('pesananSearchInfo');
        const invoiceSearchInfo = document.getElementById('invoiceSearchInfo');
        const pesananCountSpan = document.getElementById('pesananCount');
        const invoiceCountSpan = document.getElementById('invoiceCount');
        
        // Indicators
        const pesananSearchIndicator = document.getElementById('pesananSearchIndicator');
        const invoiceSearchIndicator = document.getElementById('invoiceSearchIndicator');
        
        // Rows
        const pesananRows = document.querySelectorAll('.pesanan-row');
        const invoiceRows = document.querySelectorAll('.invoice-row');
        
        // No Results
        const pesananNoResults = document.getElementById('pesananNoResults');
        const invoiceNoResults = document.getElementById('invoiceNoResults');
        
        // Empty states
        const pesananEmpty = document.getElementById('pesananEmpty');
        const invoiceEmpty = document.getElementById('invoiceEmpty');

        // SEARCH PESANAN FUNCTION
        function searchPesananData() {
            const searchTerm = searchPesanan.value.toLowerCase().trim();
            let visibleCount = 0;

            pesananRows.forEach(row => {
                const kode = row.dataset.kode || '';
                const client = row.dataset.client || '';
                const layanan = row.dataset.layanan || '';
                
                const matches = kode.includes(searchTerm) || 
                               client.includes(searchTerm) || 
                               layanan.includes(searchTerm);
                
                if (matches || searchTerm === '') {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Update UI for Pesanan
            if (searchTerm) {
                pesananSearchInfo.classList.remove('hidden');
                pesananCountSpan.textContent = visibleCount;
                clearPesanan.classList.remove('hidden');
                
                if (pesananRows.length > 0) {
                    pesananSearchIndicator.classList.remove('hidden');
                }
                
                if (pesananRows.length > 0) {
                    if (visibleCount === 0) {
                        pesananNoResults.classList.remove('hidden');
                        if (pesananEmpty) pesananEmpty.style.display = 'none';
                    } else {
                        pesananNoResults.classList.add('hidden');
                    }
                }
            } else {
                pesananSearchInfo.classList.add('hidden');
                clearPesanan.classList.add('hidden');
                pesananSearchIndicator.classList.add('hidden');
                pesananNoResults.classList.add('hidden');
                
                if (pesananEmpty && pesananRows.length === 0) {
                    pesananEmpty.style.display = '';
                }
            }
        }

        // SEARCH INVOICE FUNCTION
        function searchInvoiceData() {
            const searchTerm = searchInvoice.value.toLowerCase().trim();
            let visibleCount = 0;

            invoiceRows.forEach(row => {
                const nomor = row.dataset.nomor || '';
                const client = row.dataset.client || '';
                const pesanan = row.dataset.pesanan || '';
                
                const matches = nomor.includes(searchTerm) || 
                               client.includes(searchTerm) || 
                               pesanan.includes(searchTerm);
                
                if (matches || searchTerm === '') {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            if (searchTerm) {
                invoiceSearchInfo.classList.remove('hidden');
                invoiceCountSpan.textContent = visibleCount;
                clearInvoice.classList.remove('hidden');
                
                if (invoiceRows.length > 0) {
                    invoiceSearchIndicator.classList.remove('hidden');
                }
                
                if (invoiceRows.length > 0) {
                    if (visibleCount === 0) {
                        invoiceNoResults.classList.remove('hidden');
                        if (invoiceEmpty) invoiceEmpty.style.display = 'none';
                    } else {
                        invoiceNoResults.classList.add('hidden');
                    }
                }
            } else {
                invoiceSearchInfo.classList.add('hidden');
                clearInvoice.classList.add('hidden');
                invoiceSearchIndicator.classList.add('hidden');
                invoiceNoResults.classList.add('hidden');
                
                if (invoiceEmpty && invoiceRows.length === 0) {
                    invoiceEmpty.style.display = '';
                }
            }
        }

        // EVENT LISTENERS
        searchPesanan.addEventListener('input', searchPesananData);
        clearPesanan.addEventListener('click', () => {
            searchPesanan.value = '';
            searchPesanan.focus();
            searchPesananData();
        });

        searchInvoice.addEventListener('input', searchInvoiceData);
        clearInvoice.addEventListener('click', () => {
            searchInvoice.value = '';
            searchInvoice.focus();
            searchInvoiceData();
        });

        resetAllButton.addEventListener('click', () => {
            searchPesanan.value = '';
            searchInvoice.value = '';
            searchPesananData();
            searchInvoiceData();
        });

        // KEYBOARD SHORTCUTS
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                searchPesanan.focus();
            }
            
            if ((e.ctrlKey || e.metaKey) && e.key === 'i') {
                e.preventDefault();
                searchInvoice.focus();
            }
            
            if (e.key === 'Escape') {
                if (document.activeElement === searchPesanan && searchPesanan.value) {
                    searchPesanan.value = '';
                    searchPesananData();
                    searchPesanan.blur();
                } else if (document.activeElement === searchInvoice && searchInvoice.value) {
                    searchInvoice.value = '';
                    searchInvoiceData();
                    searchInvoice.blur();
                }
            }
        });
    });

    window.addEventListener('beforeunload', function(e) {
        if (e.target.activeElement.tagName === 'A' && 
            e.target.activeElement.getAttribute('href') !== '#') {
            sessionStorage.removeItem('dashboard_loaded');
        }
    });
</script>
@endsection