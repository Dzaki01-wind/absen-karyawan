<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensi';
    protected $fillable = [
        'user_id',    
        'nama',
        'tanggal',
        'jam_masuk',
        'jam_keluar',
        'catatan',
        'status'
    ];
}
