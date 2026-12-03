<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriBuku extends Model
{
    protected $fillable = [
        'kode_kategori',
        'nama_kategori',
        'frekuensi_awal',
        'peminjam_awal',
        'stok_awal',
        'stok_tersedia',
    ];

    public function peminjamen()
    {
        return $this->hasMany(Peminjaman::class);
    }
}