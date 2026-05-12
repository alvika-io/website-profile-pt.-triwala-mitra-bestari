<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'tahun'];

    public function fotos()
{
    return $this->hasMany(GaleriFoto::class, 'album_id');
}

public function videos()
{
    return $this->hasMany(GaleriVideo::class, 'album_id');
}

}
