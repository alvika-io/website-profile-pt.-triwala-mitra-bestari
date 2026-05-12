<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LowonganPekerjaan extends Model
{
    use HasFactory;

    protected $table = 'lowongan_pekerjaans';

    protected $fillable = [
        'judul',
        'lokasi',
        'deskripsi',
        'persyaratan',
        'jenis_pekerjaan',
        'posisi',
    ];
}
