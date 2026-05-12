<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Berita extends Model
{
    use HasFactory;

    protected $table = 'beritas';

    protected $fillable = [
        'judul',
        'subjudul',
        'cover',
        'gambar_tambahan',
        'konten',
        'tanggal',
        'kategori_id', // mass assignment
        'tags',        // tambahkan tags
    ];

    protected $casts = [
        'gambar_tambahan' => 'array',
        'tanggal' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        // otomatis buat slug dari judul
        static::creating(function ($berita) {
            $berita->slug = Str::slug($berita->judul);
        });

        static::updating(function ($berita) {
            $berita->slug = Str::slug($berita->judul);
        });
    }

    // 🔗 Relasi ke kategori
    public function kategori()
    {
        return $this->belongsTo(KategoriBerita::class, 'kategori_id');
    }

    // 📌 Helper untuk menampilkan tags sebagai array
    public function getTagsArrayAttribute()
    {
        return $this->tags ? explode(',', $this->tags) : [];
    }
}
