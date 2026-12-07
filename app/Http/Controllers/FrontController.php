<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Artikel;
use App\Models\Profil;
use App\Models\Galeri;

class FrontController extends Controller
{
    public function home()
    {
        $profil = Profil::first();
        $produks = Produk::latest()->take(6)->get();
        return view('front.home', compact('profil', 'produks'));
    }

    public function produk()
    {
        $produks = Produk::latest()->get();
        return view('front.produk', compact('produks'));
    }

    public function artikel()
    {
        $artikels = Artikel::latest()->get();
        return view('front.artikel', compact('artikels'));
    }

    public function galeri()
    {
        $galeris = Galeri::latest()->get();
        return view('front.galeri', compact('galeris'));
    }
}