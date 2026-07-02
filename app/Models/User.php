<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'nim',
        'prodi',
        'no_hp',
        'status_keanggotaan',
        'foto',
        'hobi',
        'asal_daerah',
        'tanggal_lahir',
        'alamat',
        'jenis_kelamin',
        'jabatan_menwa',
        'media_sosial_ig',
        'bio',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi ke absensi
    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    // Relasi ke pengumuman 
    public function pengumumans()
    {
        return $this->hasMany(Pengumuman::class);
    }

    public function viewedPengumumans()
    {
        return $this->belongsToMany(Pengumuman::class, 'pengumuman_views', 'user_id', 'pengumuman_id')
                ->withPivot('viewed_at')
                ->withTimestamps();
    }
}