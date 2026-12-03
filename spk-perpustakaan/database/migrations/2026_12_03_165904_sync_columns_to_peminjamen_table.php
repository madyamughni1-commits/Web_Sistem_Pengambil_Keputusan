<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjamen', function (Blueprint $table) {
            if (!Schema::hasColumn('peminjamen', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('peminjamen', 'nama_peminjam')) {
                $table->string('nama_peminjam')->nullable();
            }
            if (!Schema::hasColumn('peminjamen', 'no_telp')) {
                $table->string('no_telp', 30)->nullable();
            }
            if (!Schema::hasColumn('peminjamen', 'instansi')) {
                $table->string('instansi')->nullable();
            }
            if (!Schema::hasColumn('peminjamen', 'kategori_buku_id')) {
                $table->unsignedBigInteger('kategori_buku_id')->nullable();
            }
            if (!Schema::hasColumn('peminjamen', 'jumlah_pinjam')) {
                $table->integer('jumlah_pinjam')->default(1);
            }
            if (!Schema::hasColumn('peminjamen', 'tanggal_pinjam')) {
                $table->date('tanggal_pinjam')->nullable();
            }
        });
    }

    public function down(): void
    {
        //
    }
};
