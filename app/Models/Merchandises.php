<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Merchandises extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 'gambar_barang', 'nama_barang', 'deskripsi_barang', 'harga_barang', 'nomor_telepon_1', 'nomor_telepon_2'
    ];
}
