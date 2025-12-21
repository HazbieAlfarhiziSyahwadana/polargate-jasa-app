<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Revisi;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class RevisiController extends Controller
{
    public function index(Request $request)
    {
        $query = Revisi::with(['pesanan.client', 'pesanan.layanan'])
            ->orderBy('created_at', 'desc');

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('pesanan', function($q) use ($search) {
                $q->where('kode_pesanan', 'like', "%{$search}%")
                  ->orWhereHas('client', function($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            })->orWhere('catatan_revisi', 'like', "%{$search}%")
              ->orWhere('catatan_admin', 'like', "%{$search}%");
        }

        $revisi = $query->paginate(10);

        return view('admin.revisi.index', compact('revisi'));
    }

    public function show(Revisi $revisi)
    {
        $revisi->load(['pesanan.client', 'pesanan.layanan', 'pesanan.paket']);
        
        return view('admin.revisi.show', compact('revisi'));
    }

    public function updateStatus(Request $request, Revisi $revisi)
    {
        $request->validate([
            'status' => 'required|in:Diminta,Sedang Dikerjakan,Selesai',
            'catatan_admin' => 'nullable|string',
            'tanggal_selesai' => 'nullable|date'
        ]);

        // Validasi jika status diubah ke Selesai harus ada link preview
        if ($request->status === 'Selesai' && !$revisi->hasLinkPreview()) {
            return redirect()->back()
                ->with('error', 'Tidak dapat mengubah status ke Selesai. Silakan upload link preview terlebih dahulu.');
        }

        DB::beginTransaction();
        try {
            $updateData = [
                'status' => $request->status,
                'catatan_admin' => $request->catatan_admin,
            ];

            if ($request->status === 'Selesai') {
                $updateData['tanggal_selesai'] = $request->tanggal_selesai ?: now();
            } else {
                $updateData['tanggal_selesai'] = null;
            }

            $revisi->update($updateData);

            // Update status pesanan jika revisi selesai
            if ($request->status === 'Selesai') {
                $revisi->pesanan->update([
                    'status' => Pesanan::STATUS_MENUNGGU_PELUNASAN
                ]);
            }

            DB::commit();

            return redirect()->back()->with('success', 'Status revisi berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memperbarui status: ' . $e->getMessage());
        }
    }

    public function uploadLink(Request $request, Revisi $revisi)
{
    $validated = $request->validate([
        'link_preview' => 'required|url',
        'catatan_hasil' => 'nullable|string|max:1000',
    ]);

    try {
        $updateData = [
            'preview_link' => $validated['link_preview'],
            'catatan_admin' => $validated['link_preview'], // Untuk kompatibilitas
        ];

        if (!empty($validated['catatan_hasil'])) {
            $updateData['catatan_hasil'] = $validated['catatan_hasil'];
        }

        $revisi->update($updateData);

        return redirect()->back()
            ->with('success', 'Link preview berhasil disimpan');
    } catch (\Exception $e) {
        return redirect()->back()
            ->with('error', 'Gagal menyimpan link preview: ' . $e->getMessage());
    }
}

    public function downloadFile(Revisi $revisi, $index)
    {
        if (!$revisi->hasFiles() || !isset($revisi->file_referensi[$index])) {
            abort(404, 'File tidak ditemukan');
        }

        $filePath = $revisi->file_referensi[$index];
        
        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'File tidak ditemukan di storage');
        }

        return Storage::disk('public')->download($filePath);
    }

    public function togglePreviewStatus(Revisi $revisi)
    {
        try {
            $revisi->update([
                'is_preview_active' => !$revisi->is_preview_active
            ]);

            $status = $revisi->is_preview_active ? 'diaktifkan' : 'dinonaktifkan';
            return redirect()->back()
                ->with('success', "Link preview berhasil $status.");
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal mengubah status link preview: ' . $e->getMessage());
        }
    }

    public function extendPreviewLink(Request $request, Revisi $revisi)
    {
        $request->validate([
            'days' => 'required|integer|min:1|max:30'
        ]);

        try {
            $revisi->update([
                'preview_expired_at' => now()->addDays($request->days)
            ]);

            return redirect()->back()
                ->with('success', "Masa aktif link preview diperpanjang {$request->days} hari.");
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperpanjang masa aktif: ' . $e->getMessage());
        }
    }

    public function destroy(Revisi $revisi)
    {
        DB::beginTransaction();
        try {
            // Hapus file jika ada
            if ($revisi->hasFiles()) {
                foreach ($revisi->file_referensi as $file) {
                    if (Storage::disk('public')->exists($file)) {
                        Storage::disk('public')->delete($file);
                    }
                }
            }

            $revisi->delete();

            DB::commit();

            return redirect()->route('admin.revisi.index')
                ->with('success', 'Revisi berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menghapus revisi: ' . $e->getMessage());
        }
    }
}
