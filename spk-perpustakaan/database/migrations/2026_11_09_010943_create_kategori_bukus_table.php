<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
    Schema::create('kategori_bukus', function (Blueprint $table) {
        $table->id();
        $table->string('nama_kategori');
        $table->integer('frekuensi_peminjaman'); // Kriteria C1
        $table->integer('jumlah_stok');           // Kriteria C2
        $table->integer('jumlah_keterlambatan'); // Kriteria C3
        $table->integer('cluster')->nullable();  // Hasil K-Means (0, 1, 2)
        $table->float('skor_saw')->nullable();   // Hasil Perankingan SAW
        $table->timestamps();
    });
    }   

    public function down(): void
    {
        Schema::dropIfExists('kategori_bukus');
    }
};