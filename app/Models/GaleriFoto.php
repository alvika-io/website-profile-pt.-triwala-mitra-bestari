<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GaleriFoto extends Model
{
    use HasFactory;

    protected $table = 'galeri_foto';

    protected $fillable = [
        'judul',
        'deskripsi',
        'path_foto',
        'album_id', // tambahkan kolom album_id
    ];

    // Relasi ke Album
    public function album()
    {
        return $this->belongsTo(Album::class, 'album_id');
    }
}
