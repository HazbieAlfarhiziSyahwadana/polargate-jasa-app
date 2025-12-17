<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with(['pesanan.layanan', 'pesanan.paket'])
            ->whereHas('pesanan', function($q) {
                $q->where('client_id', Auth::id());
            })
            ->latest();

        // Batalkan invoice yang melewati jatuh tempo (12 jam)
        $this->batalkanInvoiceJatuhTempo();

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_invoice', 'like', "%{$search}%")
                  ->orWhereHas('pesanan', function ($pesananQuery) use ($search) {
                      $pesananQuery->where('kode_pesanan', 'like', "%{$search}%")
                                  ->orWhereHas('layanan', function ($layananQuery) use ($search) {
                                      $layananQuery->where('nama_layanan', 'like', "%{$search}%");
                                  })
                                  ->orWhereHas('paket', function ($paketQuery) use ($search) {
                                      $paketQuery->where('nama_paket', 'like', "%{$search}%");
                                  });
                  });
            });
        }

        $invoices = $query->paginate(10);

        return view('client.invoice.index', compact('invoices'));
    }

    private function batalkanInvoiceJatuhTempo()
    {
        try {
            $invoices = Invoice::whereHas('pesanan', function($q) {
                    $q->where('client_id', Auth::id())
                      ->where('status', '!=', 'Dibatalkan'); // Hanya pesanan aktif
                })
                ->where('status', 'Belum Dibayar')
                ->where('tanggal_jatuh_tempo', '<', now())
                ->get();

            foreach ($invoices as $invoice) {
                \Log::info('Membatalkan invoice jatuh tempo (12 jam)', [
                    'invoice_id' => $invoice->id,
                    'nomor_invoice' => $invoice->nomor_invoice,
                    'tipe' => $invoice->tipe,
                    'tanggal_jatuh_tempo' => $invoice->tanggal_jatuh_tempo,
                    'waktu_sekarang' => now()->format('Y-m-d H:i:s')
                ]);

                $invoice->update([
                    'status' => 'Dibatalkan',
                    'alasan_penolakan' => 'Invoice dibatalkan secara otomatis karena melewati tenggat waktu 12 jam'
                ]);

                // Jika invoice DP dibatalkan, batalkan juga pesanannya
                if ($invoice->tipe === 'DP') {
                    $invoice->pesanan->update([
                        'status' => 'Dibatalkan',
                        'alasan_pembatalan' => 'Pesanan dibatalkan otomatis karena invoice DP melewati tenggat waktu 12 jam'
                    ]);
                    
                    \Log::info('Pesanan dibatalkan karena invoice DP jatuh tempo (12 jam)', [
                        'pesanan_id' => $invoice->pesanan->id,
                        'kode_pesanan' => $invoice->pesanan->kode_pesanan,
                        'invoice_id' => $invoice->id
                    ]);
                }
            }
        } catch (\Exception $e) {
            \Log::error('Error dalam membatalkan invoice jatuh tempo: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $invoice = Invoice::with([
            'pesanan.client',
            'pesanan.layanan', 
            'pesanan.paket',
            'pesanan.addons',
            'pembayaran'
        ])
        ->whereHas('pesanan', function($q) {
            $q->where('client_id', Auth::id())
              ->where('status', '!=', 'Dibatalkan'); // Hanya pesanan aktif
        })
        ->findOrFail($id);

        // Cek dan batalkan jika jatuh tempo (12 jam)
        if ($invoice->status === 'Belum Dibayar' && $invoice->tanggal_jatuh_tempo < now()) {
            $invoice->update([
                'status' => 'Dibatalkan',
                'alasan_penolakan' => 'Invoice dibatalkan secara otomatis karena melewati tenggat waktu 12 jam'
            ]);
            
            // Jika invoice DP dibatalkan, batalkan juga pesanannya
            if ($invoice->tipe === 'DP') {
                $invoice->pesanan->update([
                    'status' => 'Dibatalkan',
                    'alasan_pembatalan' => 'Pesanan dibatalkan otomatis karena invoice DP melewati tenggat waktu 12 jam'
                ]);
            }
            
            $invoice->refresh();
        }

        // Hitung sisa waktu pembayaran (dalam jam dan menit)
        $sisaWaktu = null;
        $sisaWaktuFormat = null;
        
        if ($invoice->status === 'Belum Dibayar' && $invoice->tanggal_jatuh_tempo > now()) {
            $diff = now()->diff($invoice->tanggal_jatuh_tempo);
            $sisaWaktu = $diff;
            
            // Format sisa waktu untuk ditampilkan
            $sisaJam = $diff->h + ($diff->days * 24);
            $sisaMenit = $diff->i;
            
            if ($sisaJam > 0 && $sisaMenit > 0) {
                $sisaWaktuFormat = $sisaJam . ' jam ' . $sisaMenit . ' menit';
            } elseif ($sisaJam > 0) {
                $sisaWaktuFormat = $sisaJam . ' jam';
            } else {
                $sisaWaktuFormat = $sisaMenit . ' menit';
            }
            
            // Jika kurang dari 1 jam, beri warning
            if ($sisaJam == 0 && $sisaMenit < 60) {
                $sisaWaktuFormat .= ' ⚠️';
            }
            
            // Jika kurang dari 2 jam, beri warning lebih kuat
            if ($sisaJam == 0 && $sisaMenit < 120) {
                $sisaWaktuFormat .= ' ⚠️ Segera bayar!';
            }
        }

        return view('client.invoice.show', compact('invoice', 'sisaWaktu', 'sisaWaktuFormat'));
    }

    public function download($id)
    {
        $invoice = Invoice::with([
            'pesanan.client',
            'pesanan.layanan',
            'pesanan.paket',
            'pesanan.addons'
        ])
        ->whereHas('pesanan', function($q) {
            $q->where('client_id', Auth::id());
        })
        ->findOrFail($id);

        // Data untuk PDF
        $data = [
            'invoice' => $invoice,
            'tanggal_cetak' => now()->format('d F Y H:i:s'),
            'perusahaan' => [
                'nama' => config('app.name', 'Polargete'),
                'alamat' => 'Jl. Contoh Alamat No. 123',
                'telepon' => '+62 812-3456-7890',
                'email' => 'info@polargete.com'
            ],
            'tenggat_waktu' => $invoice->tanggal_jatuh_tempo->format('d F Y H:i:s'),
            'tenggat_info' => 'Tenggat waktu pembayaran: 12 jam'
        ];

        $pdf = Pdf::loadView('pdf.invoice', $data)
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'defaultFont' => 'sans-serif',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
            ]);

        return $pdf->download('invoice-' . $invoice->nomor_invoice . '.pdf');
    }

    public function bayar($id)
    {
        $invoice = Invoice::with(['pesanan'])
            ->whereHas('pesanan', function($q) {
                $q->where('client_id', Auth::id())
                  ->where('status', '!=', 'Dibatalkan'); // Hanya pesanan aktif
            })
            ->findOrFail($id);

        // Validasi invoice
        if ($invoice->status !== 'Belum Dibayar') {
            return redirect()->back()->with('error', 'Invoice sudah dibayar atau dibatalkan.');
        }

        if ($invoice->tanggal_jatuh_tempo < now()) {
            return redirect()->back()->with('error', 'Invoice sudah melewati tenggat waktu 12 jam.');
        }

        // Validasi jika pesanan sudah dibatalkan
        if ($invoice->pesanan->status === 'Dibatalkan') {
            return redirect()->back()->with('error', 'Tidak dapat membayar invoice karena pesanan sudah dibatalkan.');
        }

        // Hitung sisa waktu untuk info tambahan
        $sisaWaktu = now()->diff($invoice->tanggal_jatuh_tempo);
        $sisaJam = $sisaWaktu->h + ($sisaWaktu->days * 24);
        $sisaMenit = $sisaWaktu->i;
        
        $sisaWaktuInfo = '';
        if ($sisaJam > 0) {
            $sisaWaktuInfo = 'Sisa waktu: ' . $sisaJam . ' jam';
            if ($sisaMenit > 0) {
                $sisaWaktuInfo .= ' ' . $sisaMenit . ' menit';
            }
        } else {
            $sisaWaktuInfo = 'Sisa waktu: ' . $sisaMenit . ' menit ⚠️';
        }
        
        // Tambahkan pesan urgent jika kurang dari 2 jam
        if ($sisaJam == 0 && $sisaMenit < 120) {
            $sisaWaktuInfo .= ' - SEGERA BAYAR!';
        }

        return redirect()->route('client.pembayaran.create', $invoice)
            ->with('info', 'Silakan lakukan pembayaran. ' . $sisaWaktuInfo);
    }

    public function extendDueDate(Request $request, $id)
    {
        $invoice = Invoice::with(['pesanan'])
            ->whereHas('pesanan', function($q) {
                $q->where('client_id', Auth::id())
                  ->where('status', '!=', 'Dibatalkan'); // Hanya pesanan aktif
            })
            ->findOrFail($id);

        // Validasi
        if ($invoice->status !== 'Belum Dibayar') {
            return redirect()->back()->with('error', 'Hanya invoice yang belum dibayar yang dapat diperpanjang.');
        }

        // Validasi jika pesanan sudah dibatalkan
        if ($invoice->pesanan->status === 'Dibatalkan') {
            return redirect()->back()->with('error', 'Tidak dapat memperpanjang invoice karena pesanan sudah dibatalkan.');
        }

        $request->validate([
            'jam_tambahan' => 'required|integer|min:1|max:12' // 🔥 UBAH: maksimal 12 jam
        ], [
            'jam_tambahan.required' => 'Jumlah jam tambahan wajib diisi.',
            'jam_tambahan.min' => 'Minimal 1 jam.',
            'jam_tambahan.max' => 'Maksimal 12 jam.'
        ]);

        try {
            $jamTambahan = (int) $request->jam_tambahan;
            $tanggalBaru = Carbon::parse($invoice->tanggal_jatuh_tempo)->addHours($jamTambahan);
            
            $invoice->update([
                'tanggal_jatuh_tempo' => $tanggalBaru
            ]);

            \Log::info('Invoice diperpanjang (12 jam system)', [
                'invoice_id' => $invoice->id,
                'nomor_invoice' => $invoice->nomor_invoice,
                'jam_tambahan' => $jamTambahan,
                'tanggal_jatuh_tempo_baru' => $tanggalBaru->format('Y-m-d H:i:s'),
                'client_id' => Auth::id()
            ]);

            return redirect()->back()->with('success', 'Tenggat waktu berhasil diperpanjang ' . $jamTambahan . ' jam hingga ' . $tanggalBaru->format('d M Y H:i'));

        } catch (\Exception $e) {
            \Log::error('Error memperpanjang invoice: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memperpanjang tenggat waktu.');
        }
    }
}