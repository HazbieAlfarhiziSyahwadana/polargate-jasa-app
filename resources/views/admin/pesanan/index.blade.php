@extends('layouts.admin')

@section('title', 'Kelola Pesanan')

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

    .card {
        transition: box-shadow 0.3s ease;
    }

    .card:hover {
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .stats-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .stats-card:hover {
        transform: scale(1.03);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
    }

    .search-input {
        transition: all 0.3s ease;
    }

    .search-input:focus {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
    }

    table tbody tr {
        transition: background-color 0.2s ease;
    }

    table tbody tr:hover {
        background-color: #f9fafb;
    }

    .btn-primary {
        transition: all 0.2s ease;
    }

    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
    }

    .badge-success { background-color: #d1fae5; color: #065f46; }
    .badge-warning { background-color: #fef3c7; color: #92400e; }
    .badge-danger { background-color: #fee2e2; color: #991b1b; }
    .badge-info { background-color: #e0f2fe; color: #075985; }

    .badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
</style>

<div class="animate-fade">
    <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Kelola Pesanan</h1>
            <p class="text-gray-600">Manajemen pesanan client</p>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-6">
        <div class="card bg-gradient-to-br from-blue-500 to-blue-600 text-white stats-card animate-slide cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm">Total Pesanan</p>
                    <p class="text-3xl font-bold mt-2">{{ $pesanan->total() }}</p>
                </div>
                <div class="bg-white bg-opacity-20 rounded-full p-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
        </div>
        
        @php
            $menungguProses = $pesanan->whereIn('status', ['Menunggu Konfirmasi', 'Menunggu Pembayaran DP', 'DP Dibayar - Menunggu Verifikasi'])->count();
        @endphp
        
        <div class="card bg-gradient-to-br from-yellow-500 to-yellow-600 text-white stats-card animate-slide delay-100 cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm">Menunggu Proses</p>
                    <p class="text-3xl font-bold mt-2">{{ $menungguProses }}</p>
                </div>
                <div class="bg-white bg-opacity-20 rounded-full p-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
        
        @php
            $sedangDikerjakan = $pesanan->whereIn('status', ['Sedang Diproses', 'Preview Siap', 'Revisi Diminta'])->count();
        @endphp
        
        <div class="card bg-gradient-to-br from-purple-500 to-purple-600 text-white stats-card animate-slide delay-200 cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm">Sedang Dikerjakan</p>
                    <p class="text-3xl font-bold mt-2">{{ $sedangDikerjakan }}</p>
                </div>
                <div class="bg-white bg-opacity-20 rounded-full p-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="card bg-gradient-to-br from-green-500 to-green-600 text-white stats-card animate-slide delay-300 cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm">Selesai</p>
                    <p class="text-3xl font-bold mt-2">{{ $pesanan->where('status', 'Selesai')->count() }}</p>
                </div>
                <div class="bg-white bg-opacity-20 rounded-full p-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="card mb-6 animate-slide delay-100">
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" 
                           id="searchInput"
                           class="search-input w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition"
                           placeholder="Cari pesanan berdasarkan kode, client, email, atau layanan...">
                </div>
            </div>

            <div class="md:w-48">
                <select id="statusFilter" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition">
                    <option value="">Semua Status</option>
                    <option value="Menunggu Konfirmasi">Menunggu Konfirmasi</option>
                    <option value="Menunggu Pembayaran DP">Menunggu Pembayaran DP</option>
                    <option value="DP Dibayar - Menunggu Verifikasi">DP Dibayar - Menunggu Verifikasi</option>
                    <option value="Sedang Diproses">Sedang Diproses</option>
                    <option value="Preview Siap">Preview Siap</option>
                    <option value="Revisi Diminta">Revisi Diminta</option>
                    <option value="Menunggu Pelunasan">Menunggu Pelunasan</option>
                    <option value="Pelunasan Dibayar - Menunggu Verifikasi">Pelunasan Dibayar - Menunggu Verifikasi</option>
                    <option value="Selesai">Selesai</option>
                    <option value="Dibatalkan">Dibatalkan</option>
                </select>
            </div>

            <div class="md:w-48">
                <select id="layananFilter" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition">
                    <option value="">Semua Layanan</option>
                    @foreach($pesanan->unique('layanan_id')->pluck('layanan') as $layanan)
                        @if($layanan)
                            <option value="{{ strtolower($layanan->nama_layanan) }}">{{ $layanan->nama_layanan }}</option>
                        @endif
                    @endforeach
                </select>
            </div>

            <button id="resetFilter" 
                    class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition-all duration-200 flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Reset
            </button>
        </div>

        <div id="searchInfo" class="mt-4 text-sm text-gray-600 hidden">
            Menampilkan <span id="resultCount" class="font-semibold text-primary-600"></span> hasil
        </div>
    </div>

    <!-- Table -->
    <div class="card animate-slide delay-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Pesanan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden md:table-cell">Layanan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Harga</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden lg:table-cell">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="pesananTableBody">
                    @forelse($pesanan as $item)
                    <tr class="pesanan-row"
                        data-kode="{{ strtolower($item->kode_pesanan) }}"
                        data-client="{{ strtolower($item->client->name) }}"
                        data-email="{{ strtolower($item->client->email) }}"
                        data-layanan="{{ strtolower($item->layanan->nama_layanan) }}"
                        data-status="{{ $item->status }}">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-start gap-3">
                                <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg p-2 flex-shrink-0">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-900">{{ $item->kode_pesanan }}</span>
                                    <div class="text-xs text-gray-500 lg:hidden">{{ $item->created_at->format('d/m/Y') }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900 font-medium">{{ $item->client->name }}</div>
                            <div class="text-xs text-gray-500 truncate max-w-xs">{{ $item->client->email }}</div>
                        </td>
                        <td class="px-6 py-4 hidden md:table-cell">
                            <div class="text-sm text-gray-900">{{ $item->layanan->nama_layanan }}</div>
                            <div class="text-xs text-gray-500">{{ $item->paket->nama_paket ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-1 text-sm font-semibold text-gray-900">
                                <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $statusClass = 'badge-info';
                                if(in_array($item->status, ['Selesai'])) $statusClass = 'badge-success';
                                if(in_array($item->status, ['Menunggu Pembayaran DP', 'Menunggu Pelunasan', 'Menunggu Konfirmasi'])) $statusClass = 'badge-warning';
                                if(in_array($item->status, ['Dibatalkan'])) $statusClass = 'badge-danger';
                            @endphp
                            <span class="{{ $statusClass }}">
                                <span class="w-2 h-2 rounded-full inline-block mr-1 {{ $statusClass == 'badge-success' ? 'bg-green-400' : ($statusClass == 'badge-warning' ? 'bg-yellow-400' : ($statusClass == 'badge-danger' ? 'bg-red-400' : 'bg-blue-400')) }}"></span>
                                {{ $item->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 hidden lg:table-cell">
                            <div class="flex items-center gap-1">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ $item->created_at->format('d/m/Y') }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex gap-2">
                                <a href="{{ route('admin.pesanan.show', $item) }}" 
                                   class="text-blue-600 hover:text-blue-900 hover:underline">
                                    Detail
                                </a>
                                @if($item->status == 'Menunggu Konfirmasi')
                                <form action="{{ route('admin.pesanan.confirm', $item) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" 
                                            class="text-green-600 hover:text-green-900 hover:underline ml-2"
                                            onclick="return confirm('Konfirmasi pesanan ini?')">
                                        Konfirmasi
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr id="emptyRow">
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center gap-4">
                                <div class="bg-gray-100 rounded-full p-6">
                                    <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-gray-500 font-medium">Tidak ada pesanan</p>
                                    <p class="text-gray-400 text-sm mt-1">Belum ada pesanan yang masuk</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div id="noResults" class="hidden px-6 py-12 text-center">
            <div class="flex flex-col items-center justify-center gap-4">
                <div class="bg-gray-100 rounded-full p-6">
                    <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-gray-500 font-medium">Tidak ada hasil ditemukan</p>
                    <p class="text-gray-400 text-sm mt-1">Coba ubah kata kunci pencarian atau filter Anda</p>
                </div>
            </div>
        </div>
        
        <!-- Pagination -->
        @if($pesanan->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $pesanan->links() }}
        </div>
        @endif
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const isFirstLoad = !sessionStorage.getItem('pesanan_loaded');
        
        if (isFirstLoad) {
            document.body.classList.add('page-load');
            sessionStorage.setItem('pesanan_loaded', 'true');
            
            setTimeout(() => {
                document.body.classList.remove('page-load');
            }, 1000);
        }

        // Search and Filter
        const searchInput = document.getElementById('searchInput');
        const statusFilter = document.getElementById('statusFilter');
        const layananFilter = document.getElementById('layananFilter');
        const resetButton = document.getElementById('resetFilter');
        const pesananRows = document.querySelectorAll('.pesanan-row');
        const searchInfo = document.getElementById('searchInfo');
        const resultCount = document.getElementById('resultCount');
        const noResults = document.getElementById('noResults');
        const emptyRow = document.getElementById('emptyRow');

        function filterPesanan() {
            const searchTerm = searchInput.value.toLowerCase();
            const statusValue = statusFilter.value.toLowerCase();
            const layananValue = layananFilter.value.toLowerCase();
            let visibleCount = 0;

            pesananRows.forEach(row => {
                const kode = row.dataset.kode;
                const client = row.dataset.client;
                const email = row.dataset.email;
                const layanan = row.dataset.layanan;
                const status = row.dataset.status;

                const matchSearch = kode.includes(searchTerm) || 
                                  client.includes(searchTerm) || 
                                  email.includes(searchTerm) ||
                                  layanan.includes(searchTerm);
                const matchStatus = statusValue === '' || status === statusValue;
                const matchLayanan = layananValue === '' || layanan === layananValue;

                if (matchSearch && matchStatus && matchLayanan) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            if (searchTerm || statusValue || layananValue) {
                searchInfo.classList.remove('hidden');
                resultCount.textContent = visibleCount;
            } else {
                searchInfo.classList.add('hidden');
            }

            if (visibleCount === 0 && pesananRows.length > 0) {
                noResults.classList.remove('hidden');
                if (emptyRow) emptyRow.style.display = 'none';
            } else {
                noResults.classList.add('hidden');
                if (emptyRow) emptyRow.style.display = '';
            }
        }

        // Debounce search input
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(filterPesanan, 300);
        });

        statusFilter.addEventListener('change', filterPesanan);
        layananFilter.addEventListener('change', filterPesanan);
        
        resetButton.addEventListener('click', () => {
            searchInput.value = '';
            statusFilter.value = '';
            layananFilter.value = '';
            filterPesanan();
        });

        // Initial filter
        filterPesanan();
    });

    window.addEventListener('beforeunload', function(e) {
        if (e.target.activeElement.tagName === 'A' && 
            e.target.activeElement.getAttribute('href') !== '#') {
            sessionStorage.removeItem('pesanan_loaded');
        }
    });
</script>
@endsection