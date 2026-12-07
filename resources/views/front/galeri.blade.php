@extends('layouts.front')
@section('content')
<div class="container my-5">
    <h2 class="fw-bold mb-4">Galeri Pemasangan Mesin EDC</h2>
    <div class="row g-4">
        @foreach($galeris as $g)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ asset($g->image) }}" class="card-img-top" style="height:190px;object-fit:cover;">
                <div class="card-body">
                    <h5 class="fw-bold">{{ $g->judul }}</h5>
                    <small class="text-primary d-block">{{ $g->nama_merchant }}</small>
                    <small class="text-muted d-block mb-2">{{ $g->lokasi }} | {{ $g->tanggal_pasang }}</small>
                    <p class="small">{{ $g->keterangan }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection