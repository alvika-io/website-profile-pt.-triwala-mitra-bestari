<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengalaman extends Model
{
    use HasFactory;

    protected $table = 'pengalaman';

    // Hanya field yang benar-benar dibutuhkan
    protected $fillable = [
        'deskripsi',
        'kategori_tahun',
    ];

    // Relasi ke detail images
    public function images()
    {
        return $this->hasMany(PengalamanImage::class, 'pengalaman_id');
    }
}
