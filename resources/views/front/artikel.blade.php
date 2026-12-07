@extends('layouts.front')
@section('content')
<div class="container my-5">
    <h2 class="fw-bold mb-4">Artikel & Panduan EDC</h2>
    <div class="row g-4">
        @foreach($artikels as $a)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ asset($a->image) }}" class="card-img-top" style="height:190px;object-fit:cover;">
                <div class="card-body">
                    <span class="badge bg-secondary mb-2">{{ $a->kategori }}</span>
                    <h5 class="fw-bold">{{ $a->judul }}</h5>
                    <small class="text-muted d-block mb-2">{{ $a->penulis }} • {{ $a->tanggal_terbit }}</small>
                    <p class="small">{{ $a->isi }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection