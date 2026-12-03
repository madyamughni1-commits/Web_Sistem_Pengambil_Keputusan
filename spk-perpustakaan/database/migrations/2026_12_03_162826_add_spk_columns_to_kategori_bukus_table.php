<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kategori_bukus', function (Blueprint $table) {
            if (!Schema::hasColumn('kategori_bukus', 'frekuensi_peminjaman')) {
                $table->integer('frekuensi_peminjaman')->default(0);
            }
            if (!Schema::hasColumn('kategori_bukus', 'jumlah_keterlambatan')) {
                $table->integer('jumlah_keterlambatan')->default(0);
            }
            if (!Schema::hasColumn('kategori_bukus', 'cluster')) {
                $table->integer('cluster')->nullable();
            }
            if (!Schema::hasColumn('kategori_bukus', 'skor_saw')) {
                $table->decimal('skor_saw', 8, 4)->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('kategori_bukus', function (Blueprint $table) {
            $cols = ['frekuensi_peminjaman', 'jumlah_keterlambatan', 'cluster', 'skor_saw'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('kategori_bukus', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
