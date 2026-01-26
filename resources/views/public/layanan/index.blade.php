@extends('layouts.app')

@section('title', 'Layanan - Polargate Jasa')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="bg-white border-b">
        <div class="max-w-6xl mx-auto px-4 py-6 flex items-center justify-between">
            <div>
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 text-sm text-blue-600 hover:text-blue-700 font-medium">
                    <span class="text-lg leading-none">&larr;</span>
                    <span>Kembali ke Beranda</span>
                </a>
                <h1 class="text-2xl font-bold text-gray-900">Layanan Kami</h1>
                <p class="text-gray-600">Pilih layanan yang sesuai kebutuhan Anda. Login hanya saat melakukan pemesanan.</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('login') }}" class="btn-secondary">Login</a>
                <a href="{{ route('register') }}" class="btn-primary">Daftar</a>
            </div>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 py-8">
        <form class="bg-white rounded-xl shadow-sm p-4 mb-6" method="GET" action="{{ route('public.layanan.index') }}">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="text-sm text-gray-600">Cari layanan</label>
                    <input class="input-field" type="text" name="search" value="{{ request('search') }}" placeholder="Nama layanan, kategori, deskripsi">
                </div>
                <div>
                    <label class="text-sm text-gray-600">Kategori</label>
                    <select class="input-field" name="kategori">
                        <option value="">Semua</option>
                        @foreach($kategoriList as $kategori)
                            <option value="{{ strtolower($kategori) }}" @selected(strtolower(request('kategori')) === strtolower($kategori))>
                                {{ $kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button class="btn-primary w-full" type="submit">Terapkan</button>
                    <a class="btn-secondary w-full text-center" href="{{ route('public.layanan.index') }}">Reset</a>
                </div>
            </div>
        </form>

        @if($layanan->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($layanan as $item)
                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden border">
                        <div class="h-48 bg-gray-100">
                            <img class="w-full h-full object-cover" src="{{ $item->gambar_url }}" alt="{{ $item->nama_layanan }}">
                        </div>
                        <div class="p-5 flex flex-col gap-3">
                            <div>
                                <span class="text-xs px-2 py-1 rounded-full bg-blue-50 text-blue-700">{{ $item->kategori }}</span>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $item->nama_layanan }}</h3>
                            <p class="text-sm text-gray-600">{{ \Illuminate\Support\Str::limit($item->deskripsi, 120) }}</p>
                            <div class="flex items-end justify-between">
                                <div>
                                    <p class="text-xs text-gray-500">Mulai dari</p>
                                    <p class="text-xl font-bold text-primary-700">Rp {{ number_format($item->harga_mulai, 0, ',', '.') }}</p>
                                </div>
                                <a class="text-sm text-blue-600 font-medium" href="{{ route('public.layanan.show', $item) }}">
                                    Lihat Detail
                                </a>
                            </div>
                            <a class="btn-primary text-center" href="{{ route('client.pesanan.create', $item) }}">Pesan Sekarang</a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $layanan->links() }}
            </div>
        @else
            <div class="bg-white rounded-xl shadow-sm p-8 text-center text-gray-600">
                Tidak ada layanan yang ditemukan.
            </div>
        @endif
    </div>
</div>
@endsection
