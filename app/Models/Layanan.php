<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    // Izinkan kolom-kolom ini diisi melalui create/update
    protected $fillable = [
        'judul',
        'deskripsi_singkat',
        'cover',
    ];
}
