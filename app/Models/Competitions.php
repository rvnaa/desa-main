<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competitions extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 'nama_peserta',  'nama_tim', 'nama_sekolah', 'nomor_handphone', 'nomor_peserta', 'nama_lomba', 'bukti_pembayaran',
    ];
}
