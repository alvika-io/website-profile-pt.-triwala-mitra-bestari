<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KerjaSamaProgram extends Model
{
    protected $table = 'kerja_sama_programs';

    protected $fillable = [
        'deskripsi',
        'tahun',
    ];
}
