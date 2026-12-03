<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambahkan kolom baru pada tabel users
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'no_telp')) {
                $table->string('no_telp', 25)->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'instansi')) {
                $table->string('instansi')->nullable()->after('no_telp');
            }
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['admin', 'user'])->default('user')->after('password');
            }
        });

        // 2. Hapus tabel lama kategori_bukus & peminjamen agar kolom lama bersih
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('peminjamen');
        Schema::dropIfExists('kategori_bukus');
        Schema::enableForeignKeyConstraints();

        // 3. Buat ulang tabel kategori_bukus sesuai dataset Hitungan Manual
        Schema::create('kategori_bukus', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kategori', 20)->unique();
            $table->string('nama_kategori');
            $table->integer('frekuensi_awal')->default(0);
            $table->integer('peminjam_awal')->default(0);
            $table->integer('stok_awal')->default(0);
            $table->integer('stok_tersedia')->default(0);
            $table->timestamps();
        });

        // 4. Buat ulang tabel peminjamen
        Schema::create('peminjamen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nama_peminjam');
            $table->string('no_telp', 25);
            $table->string('instansi');
            $table->foreignId('kategori_buku_id')->constrained('kategori_bukus')->onDelete('cascade');
            $table->integer('jumlah_pinjam');
            $table->date('tanggal_pinjam');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('peminjamen');
        Schema::dropIfExists('kategori_bukus');
        Schema::enableForeignKeyConstraints();
    }
};