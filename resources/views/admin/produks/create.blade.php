<!-- resources/views/admin/produks/create.blade.php -->
@extends('layouts.admin')
@section('content')
<div class="card"><div class="card-header fw-bold">Tambah Produk EDC</div><div class="card-body">
    <form action="{{ route('produks.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3"><label>Kode EDC</label><input type="text" name="kode_edc" class="form-control" required></div>
        <div class="mb-3"><label>Nama EDC</label><input type="text" name="nama_edc" class="form-control" required></div>
        <div class="mb-3"><label>Merk</label><input type="text" name="merk" class="form-control" required></div>
        <div class="mb-3"><label>Koneksi</label><input type="text" name="koneksi" class="form-control" required></div>
        <div class="mb-3"><label>Harga</label><input type="number" name="harga" class="form-control" required></div>
        <div class="mb-3"><label>Stok</label><input type="number" name="stok" class="form-control" required></div>
        <div class="mb-3"><label>Spesifikasi</label><textarea name="spesifikasi" class="form-control" required></textarea></div>
        <div class="mb-3"><label>Gambar</label><input type="file" name="image" class="form-control" required></div>
        <button class="btn btn-primary">Simpan</button>
    </form>
</div></div>
@endsection