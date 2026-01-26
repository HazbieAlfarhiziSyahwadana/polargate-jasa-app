<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Setting;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $layananByKategori = Layanan::active()
            ->with([
                'paket' => function ($query) {
                    $query->where('is_active', true)->orderBy('harga', 'asc');
                },
                'addons' => function ($query) {
                    $query->where('is_active', true)->orderBy('harga', 'asc');
                },
            ])
            ->orderBy('nama_layanan')
            ->get()
            ->groupBy('kategori');

        $logo = Setting::get('logo');
        $whatsapp = Setting::get('whatsapp_number', '6281234567890');

        return view('landing', compact('layananByKategori', 'logo', 'whatsapp'));
    }
}
