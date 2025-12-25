<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcements extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 'slug',  'judul', 'thumbnail', 'tanggal', 'author', 'kategori', 'content',
    ];
}
