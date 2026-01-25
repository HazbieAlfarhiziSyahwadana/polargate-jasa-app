@extends('layouts.client')

@section('title', 'Pembayaran Invoice')

@section('content')
<div class="mb-6">
    <a href="{{ route('client.invoice.index') }}" class="text-primary-600 hover:text-primary-700 text-sm mb-4 inline-block">
        ← Kembali ke Daftar Invoice
    </a>
    <h1 class="text-3xl font-bold text-gray-800">Pembayaran Invoice</h1>
    <p class="text-gray-600">Upload bukti pembayaran Anda</p>
</div>

{{-- Alert Messages --}}
@if(session('error'))
<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
    <strong class="font-bold">Error!</strong>
    <span class="block sm:inline">{{ session('error') }}</span>
</div>
@endif

@if($errors->any())
<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
    <strong class="font-bold">Terjadi kesalahan:</strong>
    <ul class="mt-2 list-disc list-inside">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Upload -->
    <div class="lg:col-span-2">
        <div class="card mb-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Detail Invoice</h2>
            
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-600">Nomor Invoice:</span>
                    <span class="font-semibold text-gray-900">{{ $invoice->nomor_invoice }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Tipe:</span>
                    <span class="font-semibold text-gray-900">{{ $invoice->tipe }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Pesanan:</span>
                    <span class="font-semibold text-gray-900">{{ $invoice->pesanan->kode_pesanan }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Layanan:</span>
                    <span class="font-semibold text-gray-900">{{ $invoice->pesanan->layanan->nama }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Paket:</span>
                    <span class="font-semibold text-gray-900">{{ $invoice->pesanan->paket->nama }}</span>
                </div>
                <div class="flex justify-between pt-3 border-t text-lg">
                    <span class="font-bold text-gray-900">Total Tagihan:</span>
                    <span class="font-bold text-primary-600">Rp {{ number_format($invoice->jumlah, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Jatuh Tempo:</span>
                    <div class="text-right">
                        <p class="font-semibold {{ optional($invoice->tanggal_jatuh_tempo)->isPast() ? 'text-red-600' : 'text-gray-900' }}">
                            {{ $invoice->tanggal_jatuh_tempo ? $invoice->tanggal_jatuh_tempo->format('d M Y H:i') : '-' }} WIB
                        </p>
                        @if($invoice->tipe === 'DP' && $invoice->status !== 'Lunas' && $invoice->tanggal_jatuh_tempo)
                        <p class="text-xs font-semibold text-red-600 mt-1">
                            Sisa waktu: <span class="deadline-countdown" data-deadline="{{ $invoice->tanggal_jatuh_tempo->toIso8601String() }}">--:--</span>
                        </p>
                        <p class="text-[11px] text-gray-500 mt-1">
                            DP wajib dibayar dalam 1 jam setelah pesanan dibuat. Lewat waktu ini pesanan akan dibatalkan otomatis.
                        </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Pembayaran -->
        <div class="card">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Upload Bukti Pembayaran</h2>
            
            {{-- PENTING: enctype="multipart/form-data" wajib ada untuk upload file --}}
            <form action="{{ route('client.pembayaran.store') }}" 
                  method="POST" 
                  enctype="multipart/form-data"
                  id="paymentForm">
                @csrf
                
                {{-- Hidden fields --}}
                <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">

                <!-- Metode Pembayaran -->
                <div class="mb-4">
                    <label for="metode_pembayaran" class="block text-gray-700 text-sm font-medium mb-2">
                        Metode Pembayaran <span class="text-red-500">*</span>
                    </label>
                    <select 
                        name="metode_pembayaran" 
                        id="metode_pembayaran" 
                        class="input-field @error('metode_pembayaran') border-red-500 @enderror"
                        required
                    >
                        <option value="">-- Pilih Metode --</option>
                        <option value="Transfer Bank BCA" {{ old('metode_pembayaran') == 'Transfer Bank BCA' ? 'selected' : '' }}>Transfer Bank BCA</option>
                        <option value="Transfer Bank Mandiri" {{ old('metode_pembayaran') == 'Transfer Bank Mandiri' ? 'selected' : '' }}>Transfer Bank Mandiri</option>
                        <option value="Transfer Bank BNI" {{ old('metode_pembayaran') == 'Transfer Bank BNI' ? 'selected' : '' }}>Transfer Bank BNI</option>
                        <option value="Transfer Bank BRI" {{ old('metode_pembayaran') == 'Transfer Bank BRI' ? 'selected' : '' }}>Transfer Bank BRI</option>
                        <option value="E-Wallet (OVO)" {{ old('metode_pembayaran') == 'E-Wallet (OVO)' ? 'selected' : '' }}>E-Wallet (OVO)</option>
                        <option value="E-Wallet (GoPay)" {{ old('metode_pembayaran') == 'E-Wallet (GoPay)' ? 'selected' : '' }}>E-Wallet (GoPay)</option>
                        <option value="E-Wallet (Dana)" {{ old('metode_pembayaran') == 'E-Wallet (Dana)' ? 'selected' : '' }}>E-Wallet (Dana)</option>
                    </select>
                    @error('metode_pembayaran')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Info Rekening Dinamis - Muncul setelah pilih metode -->
                <div id="accountInfo" class="mb-4 hidden">
                    <div class="bg-gradient-to-r from-blue-50 to-blue-100 border-2 border-blue-300 rounded-lg p-4 shadow-sm animate-slideDown">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 mr-3">
                                <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-blue-900 mb-3 text-sm">💳 Transfer ke Rekening Berikut:</h4>
                                <div id="accountDetails" class="bg-white rounded-lg p-4 border-2 border-blue-200 shadow-sm">
                                    <!-- Akan diisi oleh JavaScript -->
                                </div>
                                <div class="mt-3 bg-yellow-50 border border-yellow-300 rounded-lg p-2">
                                    <p class="text-xs text-yellow-800 flex items-start">
                                        <svg class="w-4 h-4 mr-1 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                        </svg>
                                        <span>Transfer sesuai <strong>nominal yang tertera di atas (Rp {{ number_format($invoice->jumlah, 0, ',', '.') }})</strong> untuk mempermudah verifikasi</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bukti Transfer -->
                <div class="mb-4">
                    <label for="bukti_pembayaran" class="block text-gray-700 text-sm font-medium mb-2">
                        Bukti Transfer <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="file" 
                        name="bukti_pembayaran" 
                        id="bukti_pembayaran" 
                        accept="image/jpeg,image/jpg,image/png"
                        class="input-field @error('bukti_pembayaran') border-red-500 @enderror"
                        required
                        onchange="previewImage(event)"
                    >
                    @error('bukti_pembayaran')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Upload screenshot/foto bukti transfer. Max 2MB (JPG, PNG)</p>
                    
                    <!-- Preview -->
                    <div id="imagePreview" class="mt-3 hidden">
                        <p class="text-sm text-gray-600 mb-2">Preview:</p>
                        <img id="preview" src="" alt="Preview" class="max-w-full h-auto rounded-lg border max-h-96">
                    </div>
                    
                    <!-- File Info -->
                    <div id="fileInfo" class="mt-2 text-xs text-gray-600 hidden"></div>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('client.invoice.index') }}" class="btn-secondary">Batal</a>
                    <button type="submit" id="submitBtn" class="btn-primary">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span id="btnText">Upload Bukti Pembayaran</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Sidebar Info -->
    <div class="space-y-6">
        <!-- Petunjuk -->
        <div class="card">
            <h3 class="font-semibold text-gray-800 mb-3">📝 Petunjuk Pembayaran</h3>
            <ol class="text-xs text-gray-700 space-y-2 list-decimal list-inside">
                <li>Pilih metode pembayaran</li>
                <li>Transfer sesuai jumlah tagihan</li>
                <li>Screenshot/foto bukti transfer</li>
                <li>Upload bukti pada form di samping</li>
                <li>Tunggu verifikasi (maks 1x24 jam)</li>
                <li>Status akan diupdate otomatis</li>
            </ol>
        </div>

        <!-- Warning -->
        <div class="card bg-yellow-50 border border-yellow-200">
            <h3 class="font-semibold text-gray-800 mb-2">⚠️ Perhatian</h3>
            <ul class="text-xs text-gray-700 space-y-1">
                <li>• Transfer tepat waktu sebelum jatuh tempo</li>
                <li>• Pastikan bukti transfer jelas terbaca</li>
                <li>• Transfer sesuai nominal yang tertera</li>
                <li>• Hubungi CS jika ada kendala</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Data rekening untuk setiap metode pembayaran
const accountData = {
    'Transfer Bank BCA': {
        bank: 'Bank BCA',
        number: '1234567890',
        name: 'PT Polargate Indonesia'
    },
    'Transfer Bank Mandiri': {
        bank: 'Bank Mandiri',
        number: '0987654321',
        name: 'PT Polargate Indonesia'
    },
    'Transfer Bank BNI': {
        bank: 'Bank BNI',
        number: '1122334455',
        name: 'PT Polargate Indonesia'
    },
    'Transfer Bank BRI': {
        bank: 'Bank BRI',
        number: '5544332211',
        name: 'PT Polargate Indonesia'
    },
    'E-Wallet (OVO)': {
        bank: 'OVO',
        number: '0812-3456-7890',
        name: 'Polargate'
    },
    'E-Wallet (GoPay)': {
        bank: 'GoPay',
        number: '0812-3456-7890',
        name: 'Polargate'
    },
    'E-Wallet (Dana)': {
        bank: 'DANA',
        number: '0812-3456-7890',
        name: 'Polargate'
    }
};

// Tampilkan info rekening saat metode dipilih
document.getElementById('metode_pembayaran').addEventListener('change', function() {
    const selectedMethod = this.value;
    const accountInfo = document.getElementById('accountInfo');
    const accountDetails = document.getElementById('accountDetails');
    
    if (selectedMethod && accountData[selectedMethod]) {
        const account = accountData[selectedMethod];
        
        accountDetails.innerHTML = `
            <div class="space-y-3">
                <div class="flex items-center justify-between pb-2 border-b border-gray-200">
                    <div>
                        <p class="text-xs text-gray-500 mb-1">Bank/E-Wallet</p>
                        <p class="font-bold text-gray-900 text-lg">${account.bank}</p>
                    </div>
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center shadow-md">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                    </div>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-1">Nomor Rekening</p>
                    <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg border border-gray-200">
                        <p class="font-bold text-blue-600 text-2xl tracking-wider font-mono" id="accountNumber">${account.number}</p>
                        <button type="button" onclick="copyAccountNumber()" class="text-xs bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-all hover:shadow-md flex items-center space-x-1 font-semibold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            <span>Salin</span>
                        </button>
                    </div>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-1">Atas Nama</p>
                    <p class="font-semibold text-gray-900 text-base">${account.name}</p>
                </div>
            </div>
        `;
        
        // Tampilkan dengan animasi
        accountInfo.classList.remove('hidden');
        
        // Smooth scroll ke info rekening
        setTimeout(() => {
            accountInfo.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 100);
    } else {
        // Sembunyikan jika tidak ada pilihan
        accountInfo.classList.add('hidden');
    }
});

// Fungsi copy nomor rekening
function copyAccountNumber() {
    const accountNumber = document.getElementById('accountNumber').textContent;
    
    // Gunakan clipboard API
    navigator.clipboard.writeText(accountNumber).then(function() {
        // Tampilkan notifikasi sukses
        const btn = event.target.closest('button');
        const originalHTML = btn.innerHTML;
        btn.innerHTML = `
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span>Tersalin!</span>
        `;
        btn.classList.add('bg-green-600');
        btn.classList.remove('bg-blue-600', 'hover:bg-blue-700');
        
        setTimeout(function() {
            btn.innerHTML = originalHTML;
            btn.classList.remove('bg-green-600');
            btn.classList.add('bg-blue-600', 'hover:bg-blue-700');
        }, 2000);
    }).catch(function(err) {
        alert('Gagal menyalin nomor rekening');
        console.error('Could not copy text: ', err);
    });
}

// Preview image dan validasi
function previewImage(event) {
    const preview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('preview');
    const fileInfo = document.getElementById('fileInfo');
    const file = event.target.files[0];
    
    if (file) {
        // Validasi tipe file
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!allowedTypes.includes(file.type)) {
            alert('Format file tidak didukung! Gunakan JPG, JPEG, atau PNG');
            event.target.value = '';
            preview.classList.add('hidden');
            fileInfo.classList.add('hidden');
            return;
        }
        
        // Validasi ukuran file (2MB = 2048KB)
        const maxSize = 2048 * 1024; // 2MB in bytes
        if (file.size > maxSize) {
            alert('Ukuran file terlalu besar! Maksimal 2MB');
            event.target.value = '';
            preview.classList.add('hidden');
            fileInfo.classList.add('hidden');
            return;
        }
        
        // Show file info
        const fileSizeKB = (file.size / 1024).toFixed(2);
        fileInfo.textContent = `File: ${file.name} (${fileSizeKB} KB)`;
        fileInfo.classList.remove('hidden');
        
        // Preview image
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    } else {
        preview.classList.add('hidden');
        fileInfo.classList.add('hidden');
    }
}

// Validasi form sebelum submit
document.getElementById('paymentForm').addEventListener('submit', function(e) {
    const fileInput = document.getElementById('bukti_pembayaran');
    const metodeInput = document.getElementById('metode_pembayaran');
    const submitBtn = document.getElementById('submitBtn');
    const btnText = document.getElementById('btnText');
    
    // Validasi metode pembayaran
    if (!metodeInput.value) {
        e.preventDefault();
        alert('Silakan pilih metode pembayaran!');
        metodeInput.focus();
        return false;
    }
    
    // Validasi file
    if (!fileInput.files || fileInput.files.length === 0) {
        e.preventDefault();
        alert('Silakan pilih file bukti pembayaran!');
        fileInput.focus();
        return false;
    }
    
    // Validasi ukuran file lagi sebelum submit
    const file = fileInput.files[0];
    const maxSize = 2048 * 1024; // 2MB
    if (file.size > maxSize) {
        e.preventDefault();
        alert('Ukuran file terlalu besar! Maksimal 2MB');
        fileInput.value = '';
        return false;
    }
    
    // Confirm submit
    if (!confirm('Apakah Anda yakin data yang diinput sudah benar?')) {
        e.preventDefault();
        return false;
    }
    
    // Disable button dan show loading
    submitBtn.disabled = true;
    submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
    btnText.textContent = 'Mengupload...';
    
    return true;
});

// Reset form jika ada error dan kembali
window.addEventListener('pageshow', function(event) {
    const submitBtn = document.getElementById('submitBtn');
    const btnText = document.getElementById('btnText');
    
    if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        btnText.textContent = 'Upload Bukti Pembayaran';
    }
});

// Trigger change event jika ada value lama (dari old())
document.addEventListener('DOMContentLoaded', function() {
    const metodeSelect = document.getElementById('metode_pembayaran');
    if (metodeSelect.value) {
        metodeSelect.dispatchEvent(new Event('change'));
    }
});
</script>
@endpush
@endsection