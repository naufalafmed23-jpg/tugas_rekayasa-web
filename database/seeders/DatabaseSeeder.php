<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Profil;
use App\Models\Artikel;
use App\Models\Galeri;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin EDC',
            'email' => 'admin@edc.local',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        Profil::create([
            'nama_unit' => 'Layanan & Katalog Mesin EDC',
            'tagline' => 'Solusi Pembayaran Non-Tunai Kartu & QRIS',
            'deskripsi' => 'Penyediaan dan pengelolaan unit mesin EDC berbagai merk untuk kebutuhan transaksi merchant.',
            'alamat' => 'Jl. Raya Serang KM 18, Cikupa, Tangerang',
            'telepon' => '(021) 555-0199',
            'email' => 'admin@edc.local',
            'image' => 'images/edc/edc1.jpg',
        ]);

        $this->call(produkseeder::class);

        for ($i = 1; $i <= 3; $i++) {
            $judul = "Panduan Penggunaan & Settlement Mesin EDC #$i";
            Artikel::create([
                'judul' => $judul,
                'slug' => Str::slug($judul) . '-' . $i,
                'kategori' => 'Panduan EDC',
                'penulis' => 'Admin EDC',
                'isi' => 'Pastikan koneksi jaringan stabil dan lakukan settlement harian agar pencatatan transaksi kasir sesuai.',
                'tanggal_terbit' => now()->subDays($i * 2)->toDateString(),
                'image' => 'images/edc/artikel1.jpg',
            ]);
        }

        for ($i = 1; $i <= 3; $i++) {
            Galeri::create([
                'judul' => "Instalasi Mesin EDC Merchant #$i",
                'nama_merchant' => "Toko & Kasir Mitra #$i",
                'lokasi' => 'Tangerang',
                'tanggal_pasang' => now()->subDays($i * 4)->toDateString(),
                'keterangan' => 'Pemasangan unit mesin EDC dan uji coba transaksi kartu serta QRIS.',
                'image' => 'images/edc/galeri1.jpg',
            ]);
        }
    }
}