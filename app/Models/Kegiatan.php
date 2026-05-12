<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use HasFactory;

    protected $table = 'kegiatan'; // Disesuaikan agar tidak pakai "s"

    protected $fillable = [
        'gambar',
        'judul',
        'deskripsi',
    ];
}
