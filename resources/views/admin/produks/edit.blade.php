<!-- resources/views/admin/produks/edit.blade.php -->
@extends('layouts.admin')
@section('content')
<div class="card"><div class="card-header fw-bold">Edit Produk EDC</div><div class="card-body">
    <form action="{{ route('produks.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="mb-3"><label>Kode EDC</label><input type="text" name="kode_edc" value="{{ $produk->kode_edc }}" class="form-control" required></div>
        <div class="mb-3"><label>Nama EDC</label><input type="text" name="nama_edc" value="{{ $produk->nama_edc }}" class="form-control" required></div>
        <div class="mb-3"><label>Merk</label><input type="text" name="merk" value="{{ $produk->merk }}" class="form-control" required></div>
        <div class="mb-3"><label>Koneksi</label><input type="text" name="koneksi" value="{{ $produk->koneksi }}" class="form-control" required></div>
        <div class="mb-3"><label>Harga</label><input type="number" name="harga" value="{{ $produk->harga }}" class="form-control" required></div>
        <div class="mb-3"><label>Stok</label><input type="number" name="stok" value="{{ $produk->stok }}" class="form-control" required></div>
        <div class="mb-3"><label>Spesifikasi</label><textarea name="spesifikasi" class="form-control" required>{{ $produk->spesifikasi }}</textarea></div>
        <div class="mb-3"><label>Ganti Gambar</label><input type="file" name="image" class="form-control"></div>
        <button class="btn btn-primary">Update</button>
    </form>
</div></div>
@endsection