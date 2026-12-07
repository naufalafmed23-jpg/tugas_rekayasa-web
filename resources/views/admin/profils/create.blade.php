<!-- resources/views/admin/profils/create.blade.php -->
@extends('layouts.admin')
@section('content')
<div class="card"><div class="card-header fw-bold">Tambah Profil</div><div class="card-body">
    <form action="{{ route('profils.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3"><label>Nama Unit</label><input type="text" name="nama_unit" class="form-control" required></div>
        <div class="mb-3"><label>Tagline</label><input type="text" name="tagline" class="form-control" required></div>
        <div class="mb-3"><label>Deskripsi</label><textarea name="deskripsi" class="form-control" required></textarea></div>
        <div class="mb-3"><label>Alamat</label><input type="text" name="alamat" class="form-control" required></div>
        <div class="mb-3"><label>Telepon</label><input type="text" name="telepon" class="form-control" required></div>
        <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
        <div class="mb-3"><label>Gambar</label><input type="file" name="image" class="form-control"></div>
        <button class="btn btn-primary">Simpan</button>
    </form>
</div></div>
@endsection