<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    use HasFactory;
    protected $table = 'view_nilai_siswa';
    protected $fillable = [
        'media_belajar_id',
        'siswa_id',
        'nis',
        'nama_siswa',
        'jk',
        'kelas_id',
        'judul_media',
        'jumlah_dijawab',
        'jumlah_dibenar',
        'jumlah_salah',
        'jumlah_soal',
        'jumlah_nilai',
    ];
    
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id', 'id');
    }


    public static function get_all_data()
    {
        return self::with([
            'kelas',
        ]);
    }
    
    
}
