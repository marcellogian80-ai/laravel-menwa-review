<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengumumanView extends Model
{
    use HasFactory;

    protected $fillable = [
        'pengumuman_id',
        'user_id',
        'viewed_at',
    ];

    public function pengumuman()
    {
        return $this->belongsTo(Pengumuman::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}