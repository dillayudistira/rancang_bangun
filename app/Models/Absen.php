<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absen extends Model
{
    protected $table = 'absen';
    protected $fillable = [
        'jadwal_id',
        'siswa_id',
        'absen_type',
        'keterangan'
    ];

   
    
   
}
