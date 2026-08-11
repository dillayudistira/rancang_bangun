<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MediaBelajar extends Model
{
    use HasFactory;
    protected $table = 'media_belajar';
    protected $fillable = [
        'judul',
        'deskripsi',
        'thumbanil',
        'link_youtube',
    ];

    public function soal()
    {
        return $this->hasMany(Soal::class, 'media_belajar_id');
    }

    public static function get_all_data()
    {
        return self::with([
            'soal',
        ]);
    }
    
   
}
