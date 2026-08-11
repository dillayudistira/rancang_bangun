<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $table = 'jadwal';
    protected $fillable = [
        'media_belajar_id',
        'tanggal',
        'jam',
        'kelas_id',
        'guru_id',
        'keterangan',
    ];

    public function media_belajar()
    {
        return $this->belongsTo(MediaBelajar::class, 'media_belajar_id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public static function get_all_data()
    {
        return self::with([
            'media_belajar',
            'guru',
            'kelas',
            'kelas.siswa',
        ]);
    }

    
}
