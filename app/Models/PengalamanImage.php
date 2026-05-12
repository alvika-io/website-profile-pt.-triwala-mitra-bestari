<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengalamanImage extends Model
{
    use HasFactory;

    protected $table = 'pengalaman_images';

    protected $fillable = [
        'pengalaman_id',
        'gambar',
    ];

    public function pengalaman()
    {
        return $this->belongsTo(Pengalaman::class, 'pengalaman_id');
    }
}
