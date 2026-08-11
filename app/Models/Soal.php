<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Soal extends Model
{
    use HasFactory;
    protected $table = 'soal';
    protected $fillable = [
        'media_belajar_id',
        'soal',
        'pilihan_a',
        'pilihan_b',
        'pilihan_c',
        'pilihan_d',
        'jawaban',
    ];

    public function media_belajar()
    {
        return $this->belongsTo(MediaBelajar::class, 'media_belajar_id');
    }

    // public function jawaban_siswa()
    // {
    //     return $this->hasMany(JawabanSiswa::class, 'soal_id');
    // }
}
