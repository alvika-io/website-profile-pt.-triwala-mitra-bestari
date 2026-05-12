<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriBerita extends Model
{
    use HasFactory;

    protected $fillable = ['nama'];

    // Relasi: 1 kategori bisa punya banyak berita
    public function beritas()
    {
        return $this->hasMany(Berita::class, 'kategori_id');
    }

    /**
     * Gunakan 'id' sebagai route model binding
     */
    public function getRouteKeyName()
    {
        return 'id';
    }
}
