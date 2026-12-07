<!-- resources/views/admin/artikels/create.blade.php -->
@extends('layouts.admin')
@section('content')
<div class="card"><div class="card-header fw-bold">Tambah Artikel</div><div class="card-body">
    <form action="{{ route('artikels.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3"><label>Judul</label><input type="text" name="judul" class="form-control" required></div>
        <div class="mb-3"><label>Kategori</label><input type="text" name="kategori" class="form-control" required></div>
        <div class="mb-3"><label>Penulis</label><input type="text" name="penulis" class="form-control" required></div>
        <div class="mb-3"><label>Tanggal Terbit</label><input type="date" name="tanggal_terbit" class="form-control" required></div>
        <div class="mb-3"><label>Isi</label><textarea name="isi" class="form-control" required></textarea></div>
        <div class="mb-3"><label>Gambar</label><input type="file" name="image" class="form-control" required></div>
        <button class="btn btn-primary">Simpan</button>
    </form>
</div></div>
@endsection