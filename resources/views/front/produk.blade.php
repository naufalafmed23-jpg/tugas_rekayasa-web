@extends('layouts.front')
@section('content')
<div class="container my-5">
    <h2 class="fw-bold mb-4 text-center">Daftar Produk Mesin EDC</h2>
    <div class="row g-4">
        @foreach($produks as $p)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ asset($p->image) }}" class="card-img-top" style="height:200px;object-fit:cover;">
                <div class="card-body">
                    <span class="badge bg-primary mb-1">{{ $p->merk }}</span>
                    <small class="text-muted float-end">{{ $p->kode_edc }}</small>
                    <h5 class="fw-bold">{{ $p->nama_edc }}</h5>
                    <p class="small text-primary">Koneksi: {{ $p->koneksi }}</p>
                    <p class="small">{{ $p->spesifikasi }}</p>
                </div>
                <div class="card-footer bg-light d-flex justify-content-between">
                    <strong class="text-success">Rp {{ number_format($p->harga, 0, ',', '.') }}</strong>
                    <span class="small">Stok: <strong>{{ $p->stok }}</strong></span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection