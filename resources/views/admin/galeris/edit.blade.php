<!-- resources/views/admin/galeris/edit.blade.php -->
@extends('layouts.admin')
@section('content')
<div class="card"><div class="card-header fw-bold">Edit Galeri</div><div class="card-body">
    <form action="{{ route('galeris.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="mb-3"><label>Judul</label><input type="text" name="judul" value="{{ $galeri->judul }}" class="form-control" required></div>
        <div class="mb-3"><label>Nama Merchant</label><input type="text" name="nama_merchant" value="{{ $galeri->nama_merchant }}" class="form-control" required></div>
        <div class="mb-3"><label>Lokasi</label><input type="text" name="lokasi" value="{{ $galeri->lokasi }}" class="form-control" required></div>
        <div class="mb-3"><label>Tanggal Pasang</label><input type="date" name="tanggal_pasang" value="{{ $galeri->tanggal_pasang }}" class="form-control" required></div>
        <div class="mb-3"><label>Keterangan</label><textarea name="keterangan" class="form-control" required>{{ $galeri->keterangan }}</textarea></div>
        <div class="mb-3"><label>Ganti Gambar</label><input type="file" name="image" class="form-control"></div>
        <button class="btn btn-primary">Update</button>
    </form>
</div></div>
@endsection