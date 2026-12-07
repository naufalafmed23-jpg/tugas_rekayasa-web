<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('produks', function (Blueprint $table) {
            $table->id();
            $table->string('kode_edc')->unique();
            $table->string('nama_edc');
            $table->string('merk');
            $table->string('koneksi');
            $table->decimal('harga', 15, 2);
            $table->integer('stok');
            $table->text('spesifikasi');
            $table->string('image');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};