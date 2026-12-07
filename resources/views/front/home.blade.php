@extends('layouts.front')
@section('content')
<div class="container my-5">
    <div class="p-4 bg-light rounded border mb-4">
        <h2 class="fw-bold">{{ $profil->nama_unit ?? 'Katalog Mesin EDC' }}</h2>
        <p class="lead text-muted">{{ $profil->tagline ?? '' }}</p>
        <p>{{ $profil->deskripsi ?? '' }}</p>
        <a href="{{ route('front.produk') }}" class="btn btn-primary">Lihat Semua Produk EDC</a>
    </div>
    <h4 class="fw-bold mb-3">Produk Mesin EDC</h4>
    <div class="row g-4">
        @foreach($produks as $p)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ asset($p->image) }}" class="card-img-top" style="height:190px;object-fit:cover;">
                <div class="card-body">
                    <small class="text-muted">{{ $p->kode_edc }} | {{ $p->merk }}</small>
                    <h5 class="fw-bold mt-1">{{ $p->nama_edc }}</h5>
                    <p class="small text-muted">{{ $p->koneksi }}</p>
                    <p class="small">{{ \Illuminate\Support\Str::limit($p->spesifikasi, 80) }}</p>
                </div>
                <div class="card-footer bg-white d-flex justify-content-between">
                    <strong class="text-success">Rp {{ number_format($p->harga, 0, ',', '.') }}</strong>
                    <span class="badge bg-dark">Stok: {{ $p->stok }}</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection