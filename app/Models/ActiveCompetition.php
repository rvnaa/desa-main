<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActiveCompetition extends Model
{
    use HasFactory;

    public $table = "active_competition";

    protected $fillable = [
        'id', 'nama_lomba',  'tipe_lomba',
    ];
}
