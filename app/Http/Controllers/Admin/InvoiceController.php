<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Pesanan;
use App\Models\Pembayaran;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with(['pesanan.client', 'pembayaran']);

        // Filter berdasarkan tipe
        if ($request->has('tipe') && $request->tipe != '') {
            $query->where('tipe', $request->tipe);
        }

        // Filter berdasarkan status
        if ($request->has('status') && $request->status != '') {
            if ($request->status == 'Menunggu Verifikasi') {
                // Jika mencari yang menunggu verifikasi, cari invoice yang punya pembayaran dengan status tersebut
                $query->whereHas('pembayaran', function($q) {
                    $q->where('status', 'Menunggu Verifikasi');
                });
            } else {
                // Status lainnya (Belum Dibayar, Lunas) ada di tabel invoice
                $query->where('status', $request->status);
            }
        }

        $invoices = $query->latest()->paginate(15);

        // Hitung statistik untuk cards
        $allInvoices = Invoice::with('pembayaran')->get();
        
        $stats = [
            'total' => $allInvoices->count(),
            'lunas' => $allInvoices->where('status', 'Lunas')->count(),
            'belum_dibayar' => $allInvoices->where('status', 'Belum Dibayar')->count(),
            'menunggu_verifikasi' => $allInvoices->filter(function($invoice) {
                return $invoice->pembayaran->where('status', 'Menunggu Verifikasi')->count() > 0;
            })->count()
        ];

        return view('admin.invoice.index', compact('invoices', 'stats'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load([
            'pesanan.client',
            'pesanan.layanan',
            'pesanan.paket',
            'pesanan.pesananAddons.addon',
            'pembayaran'
        ]);

        return view('admin.invoice.show', compact('invoice'));
    }

    public function createDP(Request $request, Pesanan $pesanan)
    {
        // Cek apakah sudah ada invoice DP
        $existingDP = $pesanan->invoices()->where('tipe', 'DP')->first();
        if ($existingDP) {
            return redirect()->back()
                ->with('error', 'Invoice DP sudah dibuat sebelumnya!');
        }

        // DP = 50% dari total harga
        $jumlahDP = $pesanan->total_harga * 0.5;

        $invoice = Invoice::create([
            'pesanan_id' => $pesanan->id,
            'tipe' => 'DP',
            'jumlah' => $jumlahDP,
            'status' => 'Belum Dibayar',
            'tanggal_jatuh_tempo' => Carbon::now()->addHour(),
        ]);

        // Update status pesanan
        $pesanan->update([
            'status' => Pesanan::STATUS_MENUNGGU_DP
        ]);

        return redirect()->back()
            ->with('success', 'Invoice DP berhasil dibuat!');
    }

    public function createPelunasan(Request $request, Pesanan $pesanan)
    {
        // Cek apakah DP sudah lunas
        $invoiceDP = $pesanan->invoices()->where('tipe', 'DP')->first();
        if (!$invoiceDP || $invoiceDP->status !== 'Lunas') {
            return redirect()->back()
                ->with('error', 'Invoice DP harus lunas terlebih dahulu!');
        }

        // Cek apakah sudah ada invoice pelunasan
        $existingPelunasan = $pesanan->invoices()->where('tipe', 'Pelunasan')->first();
        if ($existingPelunasan) {
            return redirect()->back()
                ->with('error', 'Invoice pelunasan sudah dibuat sebelumnya!');
        }

        // Pelunasan = 50% sisanya
        $jumlahPelunasan = $pesanan->total_harga * 0.5;

        $invoice = Invoice::create([
            'pesanan_id' => $pesanan->id,
            'tipe' => 'Pelunasan',
            'jumlah' => $jumlahPelunasan,
            'status' => 'Belum Dibayar',
            'tanggal_jatuh_tempo' => Carbon::now()->addHour(),
        ]);

        // Update status pesanan
        $pesanan->update([
            'status' => Pesanan::STATUS_MENUNGGU_PELUNASAN
        ]);

        return redirect()->back()
            ->with('success', 'Invoice pelunasan berhasil dibuat!');
    }

    public function pendingPayments()
    {
        $pembayaran = Pembayaran::where('status', 'Menunggu Verifikasi')
            ->with(['invoice.pesanan.client'])
            ->latest()
            ->paginate(15);

        return view('admin.pembayaran.pending', compact('pembayaran'));
    }

    public function verifyPayment(Request $request, Pembayaran $pembayaran)
    {
        if ($pembayaran->status !== 'Menunggu Verifikasi') {
            return redirect()->back()
                ->with('error', 'Pembayaran ini sudah diverifikasi sebelumnya!');
        }

        $validated = $request->validate([
            'catatan_verifikasi' => 'nullable|string',
        ]);

        // Update pembayaran
        $pembayaran->update([
            'status' => 'Diterima',
            'catatan_verifikasi' => $validated['catatan_verifikasi'] ?? 'Pembayaran diterima.',
            'tanggal_verifikasi' => now(),
            'verified_by' => Auth::id(),
        ]);

        // Update invoice menjadi lunas
        $pembayaran->invoice->update([
            'status' => 'Lunas'
        ]);

        // Update status pesanan
        $pesanan = $pembayaran->invoice->pesanan;
        if ($pembayaran->invoice->tipe === 'DP') {
            $pesanan->update(['status' => Pesanan::STATUS_DIPROSES]);
        } else {
            if ($pesanan->file_final) {
                $pesanan->update(['status' => Pesanan::STATUS_SELESAI]);
            } else {
                $pesanan->update(['status' => Pesanan::STATUS_MENUNGGU_FILE_FINAL]);
            }
        }

        return redirect()->back()
            ->with('success', 'Pembayaran berhasil diverifikasi!');
    }

   // Di app/Http/Controllers/Admin/InvoiceController.php

public function rejectPayment(Request $request, Pembayaran $pembayaran)
{
    if ($pembayaran->status !== 'Menunggu Verifikasi') {
        return redirect()->back()
            ->with('error', 'Pembayaran ini sudah diverifikasi sebelumnya!');
    }

    $validated = $request->validate([
        'catatan_verifikasi' => 'required|string',
        'batalkan_pesanan' => 'nullable|boolean', // Opsi untuk membatalkan pesanan
    ], [
        'catatan_verifikasi.required' => 'Alasan penolakan wajib diisi.',
    ]);

    try {
        DB::beginTransaction();

        // Update pembayaran
        $pembayaran->update([
            'status' => 'Ditolak',
            'catatan_verifikasi' => $validated['catatan_verifikasi'],
            'tanggal_verifikasi' => now(),
            'verified_by' => Auth::id(),
        ]);

        // Jika admin memilih untuk membatalkan pesanan
            if ($request->has('batalkan_pesanan') && $request->batalkan_pesanan) {
                $pesanan = $pembayaran->invoice->pesanan;
                
                $pesanan->update([
                    'status' => Pesanan::STATUS_DIBATALKAN,
                    'alasan_pembatalan' => 'Pesanan dibatalkan karena pembayaran ditolak: ' . $validated['catatan_verifikasi']
                ]);

            // Invoice akan otomatis dibatalkan melalui observer
        }

        DB::commit();

        return redirect()->back()
            ->with('success', 'Pembayaran ditolak. Client akan diminta upload ulang bukti pembayaran.');

    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Error menolak pembayaran: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Gagal menolak pembayaran: ' . $e->getMessage());
    }
}

    public function download(Invoice $invoice)
    {
        $invoice->load([
            'pesanan.client',
            'pesanan.layanan',
            'pesanan.paket',
            'pesanan.addons',
        ]);

        $pdf = Pdf::loadView('pdf.invoice', [
            'invoice' => $invoice,
        ])->setPaper('a4');

        return $pdf->download('invoice-' . $invoice->nomor_invoice . '.pdf');
    }
}
