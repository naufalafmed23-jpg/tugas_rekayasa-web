<!-- resources/views/admin/profils/edit.blade.php -->
@extends('layouts.admin')
@section('content')
<div class="card"><div class="card-header fw-bold">Edit Profil</div><div class="card-body">
    <form action="{{ route('profils.update', $profil->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="mb-3"><label>Nama Unit</label><input type="text" name="nama_unit" value="{{ $profil->nama_unit }}" class="form-control" required></div>
        <div class="mb-3"><label>Tagline</label><input type="text" name="tagline" value="{{ $profil->tagline }}" class="form-control" required></div>
        <div class="mb-3"><label>Deskripsi</label><textarea name="deskripsi" class="form-control" required>{{ $profil->deskripsi }}</textarea></div>
        <div class="mb-3"><label>Alamat</label><input type="text" name="alamat" value="{{ $profil->alamat }}" class="form-control" required></div>
        <div class="mb-3"><label>Telepon</label><input type="text" name="telepon" value="{{ $profil->telepon }}" class="form-control" required></div>
        <div class="mb-3"><label>Email</label><input type="email" name="email" value="{{ $profil->email }}" class="form-control" required></div>
        <div class="mb-3"><label>Ganti Gambar</label><input type="file" name="image" class="form-control"></div>
        <button class="btn btn-primary">Update</button>
    </form>
</div></div>
@endsection