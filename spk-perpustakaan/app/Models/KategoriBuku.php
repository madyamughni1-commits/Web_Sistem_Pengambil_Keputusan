<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriBuku extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kategori',
        'frekuensi_peminjaman',
        'jumlah_stok',
        'jumlah_keterlambatan',
        'cluster',
        'skor_saw',
    ];
}