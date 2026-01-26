<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class PublicLayananController extends Controller
{
    public function index(Request $request)
    {
        $query = Layanan::active()
            ->with(['paket' => function ($query) {
                $query->where('is_active', true)->orderBy('harga', 'asc');
            }]);

        if ($request->filled('kategori')) {
            $rawKategori = strtolower($request->kategori);
            $kategoriMap = [
                'multimedia' => 'Multimedia',
                'it' => 'IT',
            ];
            if (array_key_exists($rawKategori, $kategoriMap)) {
                $query->where('kategori', $kategoriMap[$rawKategori]);
            }
        }

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $layanan = $query->latest()->paginate(12)->withQueryString();
        $kategoriList = Layanan::active()->distinct()->pluck('kategori');

        return view('public.layanan.index', compact('layanan', 'kategoriList'));
    }

    public function show(Layanan $layanan)
    {
        if (!$layanan->is_active) {
            abort(404, 'Layanan tidak ditemukan atau tidak aktif');
        }

        $layanan->load([
            'paket' => function ($query) {
                $query->where('is_active', true)->orderBy('harga', 'asc');
            },
            'addons' => function ($query) {
                $query->where('is_active', true)->orderBy('harga', 'asc');
            },
        ]);

        $layananTerkait = Layanan::where('kategori', $layanan->kategori)
            ->where('id', '!=', $layanan->id)
            ->active()
            ->limit(6)
            ->get();

        return view('public.layanan.show', compact('layanan', 'layananTerkait'));
    }
}

