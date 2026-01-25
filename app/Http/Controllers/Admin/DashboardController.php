<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\User;
use App\Models\Layanan;
use App\Models\Invoice;
use App\Models\Pembayaran;
use App\Models\Revisi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Helpers\FileHelper;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // ==========================================
        // 🔍 FITUR SEARCH
        // ==========================================
        $search = $request->input('search');
        
        // ==========================================
        // 📊 DATA STATISTIK UTAMA - EXCLUDE DIBATALKAN
        // ==========================================
        
        // Total semua pesanan (EXCLUDE Dibatalkan)
        $total_pesanan = Pesanan::where('status', '!=', 'Dibatalkan')->count();
        
        // Total client
        $total_client = User::where('role', 'client')->count();
        
        // ✅ Pesanan aktif (EXCLUDE Selesai dan Dibatalkan)
        $pesanan_aktif = Pesanan::whereNotIn('status', ['Selesai', 'Dibatalkan'])
            ->count();
        
        // ✅ Pendapatan total (hanya dari invoice lunas dari pesanan yang tidak dibatalkan)
        $pendapatan_total = Invoice::where('status', 'Lunas')
            ->whereHas('pesanan', function($q) {
                $q->where('status', '!=', 'Dibatalkan');
            })
            ->sum('jumlah');

        // ==========================================
        // 📈 STATISTIK PESANAN PER STATUS
        // ==========================================
        $pesanan_per_status = Pesanan::where('status', '!=', 'Dibatalkan')
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status');

        // ==========================================
        // 💰 STATISTIK INVOICE PER TIPE - EXCLUDE PESANAN DIBATALKAN
        // ==========================================
        $invoice_stats = [
            'dp' => [
                'total' => Invoice::where('tipe', 'DP')
                    ->where('status', '!=', 'Dibatalkan')
                    ->whereHas('pesanan', function($q) {
                        $q->where('status', '!=', 'Dibatalkan');
                    })
                    ->count(),
                
                'lunas' => Invoice::where('tipe', 'DP')
                    ->where('status', 'Lunas')
                    ->whereHas('pesanan', function($q) {
                        $q->where('status', '!=', 'Dibatalkan');
                    })
                    ->count(),
                
                'pending' => Invoice::where('tipe', 'DP')
                    ->whereIn('status', ['Belum Dibayar', 'Belum Lunas'])
                    ->whereHas('pesanan', function($q) {
                        $q->where('status', '!=', 'Dibatalkan');
                    })
                    ->count(),
                
                'total_amount' => Invoice::where('tipe', 'DP')
                    ->where('status', '!=', 'Dibatalkan')
                    ->whereHas('pesanan', function($q) {
                        $q->where('status', '!=', 'Dibatalkan');
                    })
                    ->sum('jumlah'),
                
                'lunas_amount' => Invoice::where('tipe', 'DP')
                    ->where('status', 'Lunas')
                    ->whereHas('pesanan', function($q) {
                        $q->where('status', '!=', 'Dibatalkan');
                    })
                    ->sum('jumlah'),
                
                'pending_amount' => Invoice::where('tipe', 'DP')
                    ->whereIn('status', ['Belum Dibayar', 'Belum Lunas'])
                    ->whereHas('pesanan', function($q) {
                        $q->where('status', '!=', 'Dibatalkan');
                    })
                    ->sum('jumlah')
            ],
            'pelunasan' => [
                'total' => Invoice::where('tipe', 'Pelunasan')
                    ->where('status', '!=', 'Dibatalkan')
                    ->whereHas('pesanan', function($q) {
                        $q->where('status', '!=', 'Dibatalkan');
                    })
                    ->count(),
                
                'lunas' => Invoice::where('tipe', 'Pelunasan')
                    ->where('status', 'Lunas')
                    ->whereHas('pesanan', function($q) {
                        $q->where('status', '!=', 'Dibatalkan');
                    })
                    ->count(),
                
                'pending' => Invoice::where('tipe', 'Pelunasan')
                    ->whereIn('status', ['Belum Dibayar', 'Belum Lunas'])
                    ->whereHas('pesanan', function($q) {
                        $q->where('status', '!=', 'Dibatalkan');
                    })
                    ->count(),
                
                'total_amount' => Invoice::where('tipe', 'Pelunasan')
                    ->where('status', '!=', 'Dibatalkan')
                    ->whereHas('pesanan', function($q) {
                        $q->where('status', '!=', 'Dibatalkan');
                    })
                    ->sum('jumlah'),
                
                'lunas_amount' => Invoice::where('tipe', 'Pelunasan')
                    ->where('status', 'Lunas')
                    ->whereHas('pesanan', function($q) {
                        $q->where('status', '!=', 'Dibatalkan');
                    })
                    ->sum('jumlah'),
                
                'pending_amount' => Invoice::where('tipe', 'Pelunasan')
                    ->whereIn('status', ['Belum Dibayar', 'Belum Lunas'])
                    ->whereHas('pesanan', function($q) {
                        $q->where('status', '!=', 'Dibatalkan');
                    })
                    ->sum('jumlah')
            ]
        ];

        // ==========================================
        // 📋 INVOICE PENDING (Perlu Perhatian) - EXCLUDE DIBATALKAN
        // ==========================================
        $invoice_pending_query = Invoice::with(['pesanan.client', 'pesanan.layanan', 'pembayaran'])
            ->where(function($query) {
                $query->whereIn('status', ['Belum Dibayar', 'Belum Lunas'])
                    ->orWhereHas('pembayaran', function($q) {
                        $q->where('status', 'Menunggu Verifikasi');
                    });
            })
            ->where('status', '!=', 'Dibatalkan')
            ->whereHas('pesanan', function($q) {
                $q->where('status', '!=', 'Dibatalkan');
            })
            ->whereIn('tipe', ['DP', 'Pelunasan']);

        // Apply search filter untuk invoice pending
        if ($search) {
            $invoice_pending_query->where(function($q) use ($search) {
                $q->where('nomor_invoice', 'like', "%{$search}%")
                  ->orWhereHas('pesanan', function($q2) use ($search) {
                      $q2->where('kode_pesanan', 'like', "%{$search}%")
                         ->orWhereHas('client', function($q3) use ($search) {
                             $q3->where('name', 'like', "%{$search}%");
                         });
                  });
            });
        }

        $invoice_pending = $invoice_pending_query->latest()->take(5)->get();

        // ==========================================
        // 📊 PENDAPATAN BULAN INI VS BULAN LALU
        // ==========================================
        $current_month = date('m');
        $current_year = date('Y');
        $last_month = $current_month == 1 ? 12 : $current_month - 1;
        $last_year = $current_month == 1 ? $current_year - 1 : $current_year;

        $pendapatan_bulan_ini = Invoice::where('status', 'Lunas')
            ->whereHas('pesanan', function($q) {
                $q->where('status', '!=', 'Dibatalkan');
            })
            ->whereMonth('created_at', $current_month)
            ->whereYear('created_at', $current_year)
            ->sum('jumlah');

        $pendapatan_bulan_lalu = Invoice::where('status', 'Lunas')
            ->whereHas('pesanan', function($q) {
                $q->where('status', '!=', 'Dibatalkan');
            })
            ->whereMonth('created_at', $last_month)
            ->whereYear('created_at', $last_year)
            ->sum('jumlah');

        $persentase_pertumbuhan = $pendapatan_bulan_lalu > 0 
            ? (($pendapatan_bulan_ini - $pendapatan_bulan_lalu) / $pendapatan_bulan_lalu) * 100 
            : ($pendapatan_bulan_ini > 0 ? 100 : 0);

        // ==========================================
        // 📦 PESANAN TERBARU (EXCLUDE Dibatalkan)
        // ==========================================
        $pesanan_terbaru_query = Pesanan::with(['client', 'layanan'])
            ->where('status', '!=', 'Dibatalkan');

        // Apply search filter untuk pesanan terbaru
        if ($search) {
            $pesanan_terbaru_query->where(function($q) use ($search) {
                $q->where('kode_pesanan', 'like', "%{$search}%")
                  ->orWhereHas('client', function($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('layanan', function($q2) use ($search) {
                      $q2->where('nama_layanan', 'like', "%{$search}%");
                  });
            });
        }

        $pesanan_terbaru = $pesanan_terbaru_query->latest()->take(5)->get();

        // ==========================================
        // 🔥 LAYANAN POPULER (EXCLUDE Pesanan Dibatalkan)
        // ==========================================
        $layanan_populer = Layanan::withCount(['pesanan' => function($query) {
                $query->where('status', '!=', 'Dibatalkan');
            }])
            ->having('pesanan_count', '>', 0)
            ->orderBy('pesanan_count', 'desc')
            ->take(10)
            ->get();

        // ==========================================
        // 💳 PEMBAYARAN PENDING
        // ==========================================
        $pembayaran_pending = Pembayaran::where('status', 'Menunggu Verifikasi')
            ->with(['invoice.pesanan.client'])
            ->whereHas('invoice', function($q) {
                $q->where('status', '!=', 'Dibatalkan')
                  ->whereHas('pesanan', function($q2) {
                      $q2->where('status', '!=', 'Dibatalkan');
                  });
            })
            ->latest()
            ->take(5)
            ->get();

        // ==========================================
        // 👥 CLIENT TERBARU
        // ==========================================
        $client_terbaru = User::where('role', 'client')
            ->withCount(['pesanan' => function($query) {
                $query->where('status', '!=', 'Dibatalkan');
            }])
            ->latest()
            ->take(5)
            ->get();

        // ==========================================
        // ✏️ REVISI PENDING
        // ==========================================
        $revisi_pending = Revisi::where('status', 'Diminta')
            ->with(['pesanan.client'])
            ->whereHas('pesanan', function($q) {
                $q->where('status', '!=', 'Dibatalkan');
            })
            ->latest()
            ->take(5)
            ->get();

        // ==========================================
        // 🏆 TOP CLIENTS
        // ==========================================
        $top_clients = User::where('role', 'client')
            ->withCount(['pesanan' => function($query) {
                $query->where('status', '!=', 'Dibatalkan');
            }])
            ->get()
            ->map(function($client) {
                $total_pembelian = Invoice::whereHas('pesanan', function($q) use ($client) {
                        $q->where('client_id', $client->id)
                          ->where('status', '!=', 'Dibatalkan');
                    })
                    ->where('status', 'Lunas')
                    ->sum('jumlah');
                
                $client->total_pembelian = $total_pembelian;
                return $client;
            })
            ->filter(function($client) {
                return $client->total_pembelian > 0;
            })
            ->sortByDesc('total_pembelian')
            ->take(5)
            ->values();

        // ==========================================
        // 📤 RETURN DATA KE VIEW
        // ==========================================
        $data = [
            // Stats utama
            'total_pesanan' => $total_pesanan,
            'total_client' => $total_client,
            'pesanan_aktif' => $pesanan_aktif,
            'pendapatan_total' => $pendapatan_total,
            
            // Statistik detail
            'pesanan_per_status' => $pesanan_per_status,
            'invoice_stats' => $invoice_stats,
            'invoice_pending' => $invoice_pending,
            'pendapatan_bulan_ini' => $pendapatan_bulan_ini,
            'pendapatan_bulan_lalu' => $pendapatan_bulan_lalu,
            'persentase_pertumbuhan' => $persentase_pertumbuhan,
            
            // Data tables
            'pesanan_terbaru' => $pesanan_terbaru,
            'layanan_populer' => $layanan_populer,
            'pembayaran_pending' => $pembayaran_pending,
            'client_terbaru' => $client_terbaru,
            'revisi_pending' => $revisi_pending,
            'top_clients' => $top_clients,
            
            // Search keyword
            'search' => $search,
        ];

        return view('admin.dashboard', $data);
    }

    // ==========================================
    // 📊 CHART API ENDPOINTS
    // ==========================================

    /**
     * Get chart data for completed orders per month
     * EXCLUDE pesanan dengan status "Dibatalkan"
     */
    public function getChartPesanan(Request $request)
    {
        $year = $request->get('year', date('Y'));
        
        // Get completed orders grouped by month (EXCLUDE Dibatalkan)
        $data = Pesanan::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as total')
            )
            ->where('status', 'Selesai')
            ->where('status', '!=', 'Dibatalkan') // Extra safety
            ->whereYear('created_at', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');
        
        // Fill in missing months with 0
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = (int) $data->get($i, 0);
        }
        
        return response()->json([
            'success' => true,
            'data' => $chartData,
            'year' => $year,
            'total' => array_sum($chartData)
        ]);
    }

    /**
     * Get chart data for revenue per month
     * EXCLUDE invoice dari pesanan yang dibatalkan
     */
    public function getChartPendapatan(Request $request)
    {
        $year = $request->get('year', date('Y'));
        
        // Get revenue from paid invoices grouped by month (EXCLUDE Dibatalkan)
        $data = Invoice::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(jumlah) as total')
            )
            ->where('status', 'Lunas')
            ->whereHas('pesanan', function($q) {
                $q->where('status', '!=', 'Dibatalkan');
            })
            ->whereYear('created_at', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');
        
        // Fill in missing months with 0
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = (int) $data->get($i, 0);
        }
        
        return response()->json([
            'success' => true,
            'data' => $chartData,
            'year' => $year,
            'total' => array_sum($chartData)
        ]);
    }

    // ==========================================
    // 👤 PROFIL METHODS (EXISTING CODE)
    // ==========================================

    public function profil()
    {
        return view('admin.profil.index', [
            'user' => Auth::user()
        ]);
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'alamat' => 'required|string',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date|before:today',
            'no_telepon' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus jpg, jpeg, atau png.',
            'foto.max' => 'Ukuran foto maksimal 2MB.',
            'alamat.required' => 'Alamat wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'no_telepon.required' => 'Nomor telepon wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
        ]);

        try {
            DB::beginTransaction();

            $dataToUpdate = [
                'name' => $validated['name'],
                'alamat' => $validated['alamat'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'usia' => Carbon::parse($validated['tanggal_lahir'])->age,
                'no_telepon' => $validated['no_telepon'],
                'email' => $validated['email'],
                'updated_at' => now(),
            ];

            if ($request->hasFile('foto')) {
                $dataToUpdate['foto'] = FileHelper::uploadFile(
                    $request->file('foto'),
                    'users',
                    $user->foto
                );
            }

            $user->update($dataToUpdate);

            DB::commit();

            return redirect()->back()->with('success', 'Profil berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            if (isset($dataToUpdate['foto'])) {
                FileHelper::deleteFile('users', $dataToUpdate['foto']);
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = Auth::user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors([
                'current_password' => 'Password lama tidak sesuai.'
            ])->withInput();
        }

        try {
            $user->update([
                'password' => Hash::make($validated['password']),
                'updated_at' => now(),
            ]);

            return redirect()->back()->with('success', 'Password berhasil diubah!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat mengubah password: ' . $e->getMessage());
        }
    }
}