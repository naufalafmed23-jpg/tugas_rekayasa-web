@extends('layouts.app')

@section('content')

<div class="bg-primary text-white text-center py-5">
    <div class="container py-5">
        <h1 class="display-4 fw-bold">
            PT MAHA MITRA SEJATI
        </h1>

        <h3>Solusi Mesin EDC Modern</h3>

        <p class="lead mt-3">
            Mendukung kemudahan transaksi pembayaran
            menggunakan teknologi Electronic Data Capture.
        </p>

        <a href="{{ route('produk.index') }}"
           class="btn btn-warning btn-lg mt-3">
            Lihat Produk EDC
        </a>
    </div>
</div>

<div class="container text-center py-5">
    <h2 class="fw-bold">Selamat Datang</h2>
    <p>
        PT Maha Mitra Sejati menyediakan solusi mesin EDC
        untuk membantu kegiatan transaksi bisnis secara
        mudah, cepat, dan praktis.
    </p>
</div>

@endsection