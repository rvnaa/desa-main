<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Members extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 'nomor_tanda_anggota', 'nama', 'alamat', 'handphone', 'gender', 'angkatan', 'tahun_masuk', 'ambalan', 'foto', 'instagram', 'twitter', 'facebook'
    ];
}
