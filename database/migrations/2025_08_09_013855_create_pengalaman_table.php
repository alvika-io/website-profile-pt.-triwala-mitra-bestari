<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengalaman', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('sub_judul')->nullable();
            $table->string('kategori_pengalaman'); // misal: kerja, organisasi, proyek
            $table->text('deskripsi');
            $table->string('kategori_tahun'); // misal: 2020-2023
            $table->string('cover')->nullable();  // gambar cover
            $table->string('banner')->nullable(); // gambar besar di detail
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengalaman');
    }
};
