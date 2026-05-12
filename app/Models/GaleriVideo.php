<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GaleriVideo extends Model
{
    use HasFactory;

    protected $fillable = ['album_id', 'judul', 'link_video', 'deskripsi'];

    public function album()
    {
        return $this->belongsTo(Album::class);
    }
}

