<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama',
        'username',
        'password',
        'level',
        'data_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'data_id', 'id');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'data_id', 'id');
    }

    public function getDataRelasiAttribute()
    {
        if (empty($this->data_id)) {
            return null;
        }

        if ($this->level == 'siswa') {
            return $this->siswa;
        }

        if ($this->level == 'guru' ||  $this->level == 'admin' || $this->level == 'kepsek') {
            return $this->guru;
        }

        return null;
    }

    public static function get_all_data()
    {
        return self::with([
            'siswa',
            'guru',
        ]);
    }
    
}
