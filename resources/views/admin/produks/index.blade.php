<!-- resources/views/admin/produks/index.blade.php -->
@extends('layouts.admin')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4 class="fw-bold">Data Produk Mesin EDC</h4>
    <div>
        <a href="{{ route('produks.pdf') }}" class="btn btn-danger me-2">Export PDF</a>
        <a href="{{ route('produks.create') }}" class="btn btn-primary">+ Tambah</a>
    </div>
</div>
<div class="card"><div class="card-body table-responsive">
    <table class="table table-bordered align-middle">
        <thead class="table-dark">
            <tr><th>No</th><th>Gambar</th><th>Kode</th><th>Nama EDC</th><th>Merk</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @foreach($produks as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td><td><img src="{{ asset($p->image) }}" width="65"></td>
                <td>{{ $p->kode_edc }}</td><td>{{ $p->nama_edc }}</td><td>{{ $p->merk }}</td>
                <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td><td>{{ $p->stok }}</td>
                <td>
                    <a href="{{ route('produks.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('produks.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus?')">
                        @csrf @method('DELETE') <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div></div>
@endsection