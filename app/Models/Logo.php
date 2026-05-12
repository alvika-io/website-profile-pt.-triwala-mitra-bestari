<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Logo extends Model
{
    use HasFactory;

    protected $fillable = [
        'logo',
        'link',
        'kategori', // tambahkan ini agar bisa diisi saat create/update
    ];
}
