<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Artikel;
use App\Models\Profil;
use App\Models\Galeri;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalProduk' => Produk::count(),
            'totalArtikel' => Artikel::count(),
            'totalProfil' => Profil::count(),
            'totalGaleri' => Galeri::count(),
        ]);
    }
}