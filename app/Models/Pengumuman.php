<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    use HasFactory;

    protected $table = 'pengumumans';  // ← WAJIB ADA

    protected $fillable = ['judul', 'isi', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function views()
    {
        return $this->hasMany(PengumumanView::class);
    }

    public function viewers()
    {
        return $this->belongsToMany(User::class, 'pengumuman_views', 'pengumuman_id', 'user_id')
                    ->withPivot('viewed_at')
                    ->withTimestamps();
    }

    public function isViewedBy($userId)
    {
        return $this->views()->where('user_id', $userId)->exists();
    }
}