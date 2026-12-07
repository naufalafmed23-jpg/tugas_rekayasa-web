<!-- resources/views/admin/profils/index.blade.php -->
@extends('layouts.admin')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4 class="fw-bold">Data Profil</h4>
    <a href="{{ route('profils.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
<div class="card"><div class="card-body table-responsive">
    <table class="table table-bordered">
        <thead class="table-dark"><tr><th>Nama Unit</th><th>Tagline</th><th>Telepon</th><th>Email</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach($profils as $pr)
            <tr>
                <td>{{ $pr->nama_unit }}</td><td>{{ $pr->tagline }}</td><td>{{ $pr->telepon }}</td><td>{{ $pr->email }}</td>
                <td>
                    <a href="{{ route('profils.edit', $pr->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('profils.destroy', $pr->id) }}" method="POST" class="d-inline">@csrf @method('DELETE') <button class="btn btn-danger btn-sm">Hapus</button></form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div></div>
@endsection