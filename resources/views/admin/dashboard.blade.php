@extends('layouts.admin')
@section('title', 'Dashboard Admin')

@section('content')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 28px;
    }
    .stat-card {
        border-radius: 16px;
        padding: 22px;
        color: #ffffff;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.12);
        transition: transform 0.2s ease;
    }
    .stat-card:hover {
        transform: translateY(-4px);
    }
    .stat-card.blue {
        background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
    }
    .stat-card.green {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
    }
    .stat-card.cyan {
        background: linear-gradient(135deg, #0284c7 0%, #06b6d4 100%);
    }
    .stat-card.amber {
        background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);
    }
    .stat-label {
        font-size: 0.9rem;
        font-weight: 600;
        opacity: 0.92;
        text-transform: uppercase;
        letter-spacing: 0.6px;
    }
    .stat-number {
        font-size: 2.5rem;
        font-weight: 800;
        margin: 8px 0 12px;
        line-height: 1;
    }
    .stat-link {
        color: #ffffff;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 700;
        background: rgba(255, 255, 255, 0.2);
        padding: 5px 11px;
        border-radius: 999px;
        display: inline-block;
    }
    .stat-link:hover {
        background: rgba(255, 255, 255, 0.32);
    }
    .quick-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }
</style>

<div class="page-head">
    <div>
        <h3>Dashboard Admin Mesin EDC</h3>
        <p style="color: #64748b; font-size: 0.92rem; margin-top: 4px;">Ringkasan data sistem katalog, panduan, profil, dan galeri pemasangan EDC</p>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card blue">
        <div class="stat-label">Produk EDC</div>
        <div class="stat-number">{{ $totalProduk }}</div>
        <a href="{{ route('produks.index') }}" class="stat-link">Kelola Produk &rarr;</a>
    </div>

    <div class="stat-card green">
        <div class="stat-label">Artikel</div>
        <div class="stat-number">{{ $totalArtikel }}</div>
        <a href="{{ route('artikels.index') }}" class="stat-link">Kelola Artikel &rarr;</a>
    </div>

    <div class="stat-card cyan">
        <div class="stat-label">Profil</div>
        <div class="stat-number">{{ $totalProfil }}</div>
        <a href="{{ route('profils.index') }}" class="stat-link">Kelola Profil &rarr;</a>
    </div>

    <div class="stat-card amber">
        <div class="stat-label">Galeri</div>
        <div class="stat-number">{{ $totalGaleri }}</div>
        <a href="{{ route('galeris.index') }}" class="stat-link">Kelola Galeri &rarr;</a>
    </div>
</div>

<div class="card-box">
    <div class="card-header-custom">Aksi Cepat Pengelolaan Data</div>
    <div class="card-body-custom">
        <div class="quick-actions">
            <a href="{{ route('produks.create') }}" class="btn btn-primary">+ Tambah Produk EDC</a>
            <a href="{{ route('produks.pdf') }}" class="btn btn-danger">Export Laporan PDF</a>
            <a href="{{ route('artikels.create') }}" class="btn btn-warning">+ Tulis Artikel</a>
            <a href="{{ route('galeris.create') }}" class="btn btn-secondary">+ Tambah Galeri</a>
            <a href="{{ route('front.home') }}" class="btn btn-primary" style="background: linear-gradient(135deg, #0f766e, #14b8a6);">Lihat Halaman Depan</a>
        </div>
    </div>
</div>
@endsection