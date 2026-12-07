<!-- resources/views/admin/galeris/index.blade.php -->
@extends('layouts.admin')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4 class="fw-bold">Data Galeri</h4>
    <a href="{{ route('galeris.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
<div class="card"><div class="card-body table-responsive">
    <table class="table table-bordered">
        <thead class="table-dark"><tr><th>No</th><th>Judul</th><th>Merchant</th><th>Lokasi</th><th>Tanggal</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach($galeris as $i => $g)
            <tr>
                <td>{{ $i+1 }}</td><td>{{ $g->judul }}</td><td>{{ $g->nama_merchant }}</td><td>{{ $g->lokasi }}</td><td>{{ $g->tanggal_pasang }}</td>
                <td>
                    <a href="{{ route('galeris.edit', $g->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('galeris.destroy', $g->id) }}" method="POST" class="d-inline">@csrf @method('DELETE') <button class="btn btn-danger btn-sm">Hapus</button></form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div></div>
@endsection