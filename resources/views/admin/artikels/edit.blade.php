<!-- resources/views/admin/artikels/edit.blade.php -->
@extends('layouts.admin')
@section('content')
<div class="card"><div class="card-header fw-bold">Edit Artikel</div><div class="card-body">
    <form action="{{ route('artikels.update', $artikel->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="mb-3"><label>Judul</label><input type="text" name="judul" value="{{ $artikel->judul }}" class="form-control" required></div>
        <div class="mb-3"><label>Kategori</label><input type="text" name="kategori" value="{{ $artikel->kategori }}" class="form-control" required></div>
        <div class="mb-3"><label>Penulis</label><input type="text" name="penulis" value="{{ $artikel->penulis }}" class="form-control" required></div>
        <div class="mb-3"><label>Tanggal Terbit</label><input type="date" name="tanggal_terbit" value="{{ $artikel->tanggal_terbit }}" class="form-control" required></div>
        <div class="mb-3"><label>Isi</label><textarea name="isi" class="form-control" required>{{ $artikel->isi }}</textarea></div>
        <div class="mb-3"><label>Ganti Gambar</label><input type="file" name="image" class="form-control"></div>
        <button class="btn btn-primary">Update</button>
    </form>
</div></div>
@endsection