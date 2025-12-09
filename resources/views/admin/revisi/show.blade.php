@extends('layouts.admin')

@section('title', 'Detail Revisi')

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
        transition: box-shadow 0.3s ease;
        background: white;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        margin-bottom: 20px;
        border: 1px solid #e5e7eb;
    }

    .btn-primary, .btn-info, .btn-success, .btn-danger {
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        border: none;
        cursor: pointer;
    }

    .btn-primary {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
    }

    .btn-info {
        background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        color: white;
    }

    .btn-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }

    .btn-danger {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
    }

    .btn-primary:hover, .btn-info:hover, .btn-success:hover, .btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
    }

    .link-preview-card {
        transition: all 0.3s ease;
        border: 2px solid #e5e7eb;
    }

    .link-preview-card:hover {
        border-color: #3b82f6;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
    }

    .copy-btn:hover {
        background-color: #f3f4f6;
    }

    .badge-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }

    .badge-warning {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }

    .badge-info {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }

    .badge-danger {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }

    .animate-spin {
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    /* Form styles */
    .form-input {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
    }

    .form-input:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .form-textarea {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 14px;
        min-height: 100px;
        resize: vertical;
        transition: all 0.3s;
    }

    .form-textarea:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .form-select {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 14px;
        background-color: white;
        transition: all 0.3s;
    }

    .form-select:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
</style>

<div class="mb-6 animate-fade">
    <a href="{{ route('admin.revisi.index') }}" class="inline-flex items-center text-primary-600 hover:text-primary-700 mb-4">
        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali ke Daftar Revisi
    </a>
    <h1 class="text-3xl font-bold text-gray-800">Detail Revisi #{{ $revisi->revisi_ke }}</h1>
    <p class="text-gray-600">{{ optional($revisi->pesanan)->kode_pesanan ?? 'N/A' }}</p>
</div>

<!-- Status Card -->
<div class="card mb-6 animate-slide delay-100">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-bold text-gray-800">Status Revisi</h2>
        @php
            $statusClass = 'badge-warning';
            if($revisi->status == 'Selesai') $statusClass = 'badge-success';
            if($revisi->status == 'Sedang Dikerjakan') $statusClass = 'badge-info';
        @endphp
        <span class="{{ $statusClass }} text-base">{{ $revisi->status }}</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-gray-50 p-4 rounded-lg">
            <p class="text-xs text-gray-500 mb-1">Tanggal Diminta</p>
            <p class="font-semibold text-gray-900">{{ $revisi->created_at->format('d M Y H:i') }}</p>
        </div>
        <div class="bg-purple-50 p-4 rounded-lg">
            <p class="text-xs text-gray-500 mb-1">Revisi Ke</p>
            <p class="font-semibold text-gray-900 text-xl">#{{ $revisi->revisi_ke }}</p>
        </div>
        <div class="bg-blue-50 p-4 rounded-lg">
            <p class="text-xs text-gray-500 mb-1">Tanggal Selesai</p>
            <p class="font-semibold text-gray-900">{{ $revisi->formatted_tanggal_selesai }}</p>
        </div>
    </div>
</div>

<!-- Informasi Pesanan -->
<div class="card mb-6 animate-slide delay-200">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Informasi Pesanan</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <div class="space-y-4">
                <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                    <svg class="w-5 h-5 text-primary-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <div>
                        <p class="text-xs text-gray-500">Kode Pesanan</p>
                        <p class="font-semibold text-gray-900">{{ optional($revisi->pesanan)->kode_pesanan ?? 'N/A' }}</p>
                    </div>
                </div>

                <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                    <svg class="w-5 h-5 text-primary-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <div>
                        <p class="text-xs text-gray-500">Pelanggan</p>
                        <p class="font-semibold text-gray-900">{{ optional($revisi->pesanan)->client?->name ?? 'N/A' }}</p>
                        <p class="text-sm text-gray-600">{{ optional($revisi->pesanan)->client?->email ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <div class="space-y-4">
                <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                    <svg class="w-5 h-5 text-primary-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    <div>
                        <p class="text-xs text-gray-500">Layanan</p>
                        <p class="font-semibold text-gray-900">{{ optional($revisi->pesanan)->layanan?->nama_layanan ?? 'N/A' }}</p>
                        <p class="text-sm text-gray-600">{{ optional($revisi->pesanan)->paket?->nama_paket ?? '-' }}</p>
                    </div>
                </div>

                <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                    <svg class="w-5 h-5 text-primary-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <p class="text-xs text-gray-500">Status Pesanan</p>
                        <span class="badge-info text-sm">{{ optional($revisi->pesanan)->status ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($revisi->pesanan)
    <div class="mt-4 pt-4 border-t border-gray-200">
        <a href="{{ route('admin.pesanan.show', $revisi->pesanan) }}" class="inline-flex items-center gap-2 text-primary-600 hover:text-primary-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
            </svg>
            Lihat Detail Pesanan
        </a>
    </div>
    @endif
</div>

<!-- Catatan Revisi dari Client -->
<div class="card mb-6 animate-slide delay-300">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Catatan Revisi dari Client</h2>
    <div class="bg-gray-50 p-6 rounded-lg">
        <p class="text-gray-700 whitespace-pre-line">{{ $revisi->catatan_revisi ?? 'Tidak ada catatan' }}</p>
    </div>
</div>

<!-- File Referensi dari Client -->
@if($revisi->hasFiles())
<div class="card mb-6 animate-slide delay-300">
    <h2 class="text-xl font-bold text-gray-800 mb-4">File Referensi dari Client ({{ $revisi->file_count }})</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($revisi->file_referensi as $index => $file)
        @php
            $filename = basename($file);
            $extension = pathinfo($file, PATHINFO_EXTENSION);
        @endphp
        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg border border-gray-200 hover:border-primary-300 transition">
            <div class="flex items-center gap-3 flex-1 min-w-0">
                @if(in_array($extension, ['jpg', 'jpeg', 'png', 'gif']))
                <svg class="w-8 h-8 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                @elseif($extension === 'pdf')
                <svg class="w-8 h-8 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                @else
                <svg class="w-8 h-8 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                @endif
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-gray-900 text-sm truncate">{{ $filename }}</p>
                    <p class="text-xs text-gray-500 uppercase">{{ $extension }}</p>
                </div>
            </div>
            <a href="{{ route('admin.revisi.download-file', [$revisi, $index]) }}" class="text-primary-600 hover:text-primary-700 p-2 hover:bg-primary-50 rounded-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
            </a>
        </div>
        @endforeach
    </div>
</div>
@endif

<!-- HASIL REVISI (Link Preview untuk Client) -->
<div class="card mb-6 animate-slide delay-400">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-bold text-gray-800">Hasil Revisi untuk Client</h2>
        @if($revisi->hasLinkPreview())
            <span class="badge-success text-sm">✓ Tersedia</span>
        @else
            <span class="badge-warning text-sm">⚠ Belum Ada</span>
        @endif
    </div>

    <!-- Form Upload/Edit Hasil Revisi -->
    <div class="space-y-4">
        <form action="{{ route('admin.revisi.upload-link', $revisi) }}" method="POST" class="space-y-4">
            @csrf
            @method('POST')
            
            <div>
                <label for="link_preview" class="block text-sm font-medium text-gray-700 mb-2">
                    <span class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                        Link Hasil Revisi
                    </span>
                </label>
                <input type="url" 
                       name="link_preview" 
                       id="link_preview" 
                       value="{{ old('link_preview', $revisi->preview_link) }}"
                       class="form-input"
                       placeholder="https://drive.google.com/file/d/..."
                       required>
                <p class="text-xs text-gray-500 mt-2">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Link ini akan diberikan kepada client untuk melihat hasil revisi.
                </p>
            </div>

            <div>
                <label for="catatan_hasil" class="block text-sm font-medium text-gray-700 mb-2">
                    <span class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                        </svg>
                        Catatan untuk Client
                    </span>
                </label>
                <textarea name="catatan_hasil" 
                          id="catatan_hasil" 
                          rows="4"
                          class="form-textarea"
                          placeholder="Contoh: Hasil revisi sudah sesuai permintaan. Silakan dicek dan berikan feedback jika ada yang perlu disesuaikan lagi...">{{ old('catatan_hasil', $revisi->catatan_hasil) }}</textarea>
                <p class="text-xs text-gray-500 mt-2">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Catatan ini akan dikirimkan ke client bersama dengan link hasil revisi.
                </p>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="btn-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                    {{ $revisi->hasLinkPreview() ? 'Update Hasil Revisi' : 'Simpan Hasil Revisi' }}
                </button>
            </div>
        </form>

        <!-- Display Hasil Revisi jika sudah ada -->
        @if($revisi->hasLinkPreview())
        <div class="mt-6 pt-6 border-t border-gray-200">
            <div class="link-preview-card bg-gradient-to-r from-blue-50 to-indigo-50 p-6 rounded-lg">
                <div class="flex items-start gap-4">
                    <div class="bg-white p-3 rounded-lg shadow-sm">
                        <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-700 mb-2">Link Hasil Revisi untuk Client:</p>
                        <div class="flex items-center gap-2 bg-white p-3 rounded-lg shadow-sm">
                            <a href="{{ $revisi->preview_link }}" 
                               target="_blank" 
                               rel="noopener noreferrer"
                               class="text-primary-600 hover:text-primary-700 flex-1 truncate font-medium text-sm underline hover:no-underline">
                                {{ $revisi->preview_link }}
                            </a>
                            <button onclick="copyLink('{{ $revisi->preview_link }}')" 
                                    class="copy-btn p-2 rounded-lg transition flex-shrink-0 hover:bg-gray-100"
                                    title="Copy link"
                                    id="copyBtn">
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                            </button>
                            <a href="{{ $revisi->preview_link }}" 
                               target="_blank"
                               rel="noopener noreferrer"
                               class="copy-btn p-2 rounded-lg transition flex-shrink-0 hover:bg-gray-100"
                               title="Buka link">
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        </div>
                        <p class="text-xs text-gray-500 mt-2 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Link ini akan dilihat oleh client. Klik untuk preview sebelum mengirim ke client.
                        </p>
                    </div>
                </div>
            </div>

            @if($revisi->catatan_hasil)
            <div class="mt-4 bg-blue-50 p-4 rounded-lg border-l-4 border-blue-500">
                <p class="text-sm font-medium text-blue-800 mb-2 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                    </svg>
                    Catatan untuk Client:
                </p>
                <p class="text-sm text-blue-700 whitespace-pre-line">{{ $revisi->catatan_hasil }}</p>
            </div>
            @endif
        </div>
        @endif
    </div>
</div>


<!-- Update Status Revisi -->
<div class="card mb-6 animate-slide delay-400">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Update Status Revisi</h2>
    
    @if($revisi->status != 'Selesai')
    <form action="{{ route('admin.revisi.update-status', $revisi) }}" method="POST" class="space-y-4">
        @csrf
        @method('PATCH')
        
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                Status Revisi
            </label>
            <select name="status" id="status" class="form-select" required>
                <option value="Diminta" {{ $revisi->status == 'Diminta' ? 'selected' : '' }}>Diminta</option>
                <option value="Sedang Dikerjakan" {{ $revisi->status == 'Sedang Dikerjakan' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                <option value="Selesai" {{ $revisi->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
            @if(!$revisi->hasLinkPreview())
            <p class="text-xs text-red-600 mt-2 flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                ⚠ Upload hasil revisi terlebih dahulu sebelum mengubah status ke "Selesai"
            </p>
            @else
            <p class="text-xs text-green-600 mt-2 flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                ✓ Hasil revisi sudah tersedia
            </p>
            @endif
        </div>

        <div id="selesaiFields" style="{{ $revisi->status == 'Selesai' ? 'display: block;' : 'display: none;' }}">
            <div>
                <label for="catatan_admin" class="block text-sm font-medium text-gray-700 mb-2">
                    <span class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        Catatan Internal untuk Tim (Opsional)
                    </span>
                </label>
                <textarea name="catatan_admin" 
                          id="catatan_admin" 
                          rows="3"
                          class="form-textarea"
                          placeholder="Contoh: Revisi diselesaikan lebih cepat karena request simple. Design sudah approve oleh lead designer...">{{ old('catatan_admin', $revisi->catatan_admin) }}</textarea>
                <p class="text-xs text-red-600 mt-2 flex items-center gap-1 font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    <strong>PENTING:</strong> Catatan ini HANYA untuk internal tim, TIDAK akan dilihat oleh client. Jangan masukkan link hasil revisi di sini!
                </p>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn-primary" id="submitStatusBtn">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Update Status
            </button>
        </div>
    </form>
    @else
    <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg">
        <div class="flex items-start gap-3">
            <svg class="w-6 h-6 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div class="flex-1">
                <h3 class="text-lg font-semibold text-green-800">Revisi Telah Selesai</h3>
                <p class="text-green-700">
                    Revisi ini telah diselesaikan pada {{ $revisi->formatted_tanggal_selesai }}
                </p>
                @if($revisi->catatan_admin)
                <div class="mt-3 p-3 bg-white rounded-lg border border-green-200">
                    <p class="text-sm font-medium text-gray-700 mb-1 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        Catatan Internal Tim:
                    </p>
                    <p class="text-sm text-gray-600 whitespace-pre-line">{{ $revisi->catatan_admin }}</p>
                    <p class="text-xs text-gray-500 mt-2 italic flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Catatan ini hanya untuk internal tim, tidak terlihat oleh client
                    </p>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Riwayat Status -->
<div class="card mt-6 animate-slide delay-600">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Riwayat Status</h2>
    
    <div class="space-y-4">
        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
            <div class="flex items-center gap-3">
                <div class="bg-green-100 rounded-full p-2">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-gray-900">Revisi Diminta</p>
                    <p class="text-sm text-gray-600">{{ $revisi->created_at->format('d M Y H:i') }}</p>
                </div>
            </div>
            <span class="badge-warning">Diminta</span>
        </div>

        @if($revisi->status_history && count($revisi->status_history) > 0)
            @foreach($revisi->status_history as $history)
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                <div class="flex items-center gap-3">
                    <div class="bg-blue-100 rounded-full p-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Status Diperbarui</p>
                        <p class="text-sm text-gray-600">{{ \Carbon\Carbon::parse($history['timestamp'])->format('d M Y H:i') }}</p>
                        <p class="text-xs text-gray-500">Oleh: {{ $history['user'] ?? 'System' }}</p>
                    </div>
                </div>
                <span class="badge-info">{{ $history['status'] }}</span>
            </div>
            @endforeach
        @endif

        @if($revisi->status == 'Selesai')
        <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg border-l-4 border-green-500">
            <div class="flex items-center gap-3">
                <div class="bg-green-100 rounded-full p-2">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-gray-900">Revisi Selesai</p>
                    <p class="text-sm text-gray-600">{{ $revisi->formatted_tanggal_selesai }}</p>
                </div>
            </div>
            <span class="badge-success">Selesai</span>
        </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animasi page load
    const isFirstLoad = !sessionStorage.getItem('revisi_detail_loaded');
    if (isFirstLoad) {
        document.body.classList.add('page-load');
        sessionStorage.setItem('revisi_detail_loaded', 'true');
        setTimeout(() => {
            document.body.classList.remove('page-load');
        }, 1000);
    }

    // Toggle form edit status selesai
    const statusSelect = document.getElementById('status');
    const selesaiFields = document.getElementById('selesaiFields');
    const submitStatusBtn = document.getElementById('submitStatusBtn');
    
    if (statusSelect && selesaiFields) {
        statusSelect.addEventListener('change', function() {
            if (this.value === 'Selesai') {
                selesaiFields.style.display = 'block';
                
                // Validasi hasil revisi sebelum mengizinkan status selesai
                const hasLinkPreview = {{ $revisi->hasLinkPreview() ? 'true' : 'false' }};
                
                if (!hasLinkPreview) {
                    alert('⚠ Harap upload hasil revisi terlebih dahulu sebelum mengubah status ke "Selesai"');
                    this.value = '{{ $revisi->status }}';
                    selesaiFields.style.display = 'none';
                    return;
                }
            } else {
                selesaiFields.style.display = 'none';
            }
        });
    }

    // Handle form submission validation
    const statusForm = document.querySelector('form[action*="update-status"]');
    if (statusForm) {
        statusForm.addEventListener('submit', function(e) {
            const status = document.getElementById('status')?.value;
            const hasLinkPreview = {{ $revisi->hasLinkPreview() ? 'true' : 'false' }};
            
            if (status === 'Selesai') {
                if (!hasLinkPreview) {
                    e.preventDefault();
                    alert('⚠ Tidak dapat menyelesaikan revisi tanpa hasil revisi. Harap upload hasil revisi terlebih dahulu.');
                    return false;
                }
            }
            
            // Show loading state
            if (submitStatusBtn) {
                submitStatusBtn.innerHTML = `
                    <svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Memproses...
                `;
                submitStatusBtn.disabled = true;
            }
        });
    }

    // Auto-expand textareas
    document.querySelectorAll('textarea').forEach(textarea => {
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
    });
});

// Copy link functionality
function copyLink(link) {
    navigator.clipboard.writeText(link).then(function() {
        const copyBtn = document.getElementById('copyBtn');
        if (copyBtn) {
            const originalHTML = copyBtn.innerHTML;
            
            copyBtn.innerHTML = `
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            `;
            copyBtn.style.color = '#10b981';
            
            setTimeout(() => {
                copyBtn.innerHTML = originalHTML;
                copyBtn.style.color = '';
            }, 2000);
        }
        
        // Show toast notification
        showToast('Link berhasil disalin ke clipboard!', 'success');
    }).catch(function(err) {
        console.error('Could not copy text: ', err);
        showToast('Gagal menyalin link', 'error');
    });
}

// Toast notification
function showToast(message, type = 'success') {
    // Remove existing toast
    const existingToast = document.getElementById('toast-notification');
    if (existingToast) {
        existingToast.remove();
    }
    
    // Create toast
    const toast = document.createElement('div');
    toast.id = 'toast-notification';
    toast.className = `fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg text-white font-medium ${
        type === 'success' ? 'bg-green-500' : 'bg-red-500'
    }`;
    toast.innerHTML = `
        <div class="flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${
                    type === 'success' ? 'M5 13l4 4L19 7' : 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'
                }"/>
            </svg>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(toast);
    
    // Remove toast after 3 seconds
    setTimeout(() => {
        toast.remove();
    }, 3000);
}
</script>

<!-- Responsive design -->
<style>
@media (max-width: 768px) {
    .card {
        padding: 16px;
    }
    
    .grid-cols-1 {
        grid-template-columns: 1fr;
    }
    
    .md\:grid-cols-2 {
        grid-template-columns: 1fr;
    }
    
    .md\:grid-cols-3 {
        grid-template-columns: 1fr;
    }
    
    .flex-col-mobile {
        flex-direction: column;
        gap: 10px;
    }
    
    .btn-primary, .btn-info, .btn-success, .btn-danger {
        width: 100%;
        justify-content: center;
    }
    
    .flex.gap-3 {
        flex-direction: column;
    }
    
    .flex.gap-3 > * {
        width: 100%;
    }
}
</style>
@endsection