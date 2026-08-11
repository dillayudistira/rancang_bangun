<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JawabanSiswa extends Model
{
    protected $table = 'jawaban_siswa';
    protected $fillable = [
        'media_belajar_id',
        'soal_id',
        'siswa_id',
        'jawaban',
    ];

    public function soal()
    {
        return $this->belongsTo(Soal::class, 'soal_id');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function media_belajar()
    {
        return $this->belongsTo(MediaBelajar::class, 'media_belajar_id');
    }
    
   
    
}
