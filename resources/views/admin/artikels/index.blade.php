<!-- resources/views/admin/artikels/index.blade.php -->
@extends('layouts.admin')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4 class="fw-bold">Data Artikel</h4>
    <a href="{{ route('artikels.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
<div class="card"><div class="card-body table-responsive">
    <table class="table table-bordered">
        <thead class="table-dark"><tr><th>No</th><th>Judul</th><th>Kategori</th><th>Penulis</th><th>Tanggal</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach($artikels as $i => $a)
            <tr>
                <td>{{ $i+1 }}</td><td>{{ $a->judul }}</td><td>{{ $a->kategori }}</td><td>{{ $a->penulis }}</td><td>{{ $a->tanggal_terbit }}</td>
                <td>
                    <a href="{{ route('artikels.edit', $a->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('artikels.destroy', $a->id) }}" method="POST" class="d-inline">@csrf @method('DELETE') <button class="btn btn-danger btn-sm">Hapus</button></form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div></div>
@endsection